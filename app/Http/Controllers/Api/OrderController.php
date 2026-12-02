<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderStatusRequest;
use App\Models\Order;
use App\Models\Product;
use App\Services\OrderService;
use App\Support\ProductOwnership;
use App\Support\RealtimeBroadcaster;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function __construct(private readonly OrderService $orderService) {}

    public function index(Request $request)
    {
        $user = $request->user();

        $query = Order::with(['product:id,user_id,name,category,price,unit,image', 'buyer:id,name,email', 'payment', 'review', 'dispute'])
            ->latest();

        if (! $user->isAdmin()) {
            $query->where(function ($q) use ($user) {
                $q->where('buyer_id', $user->id)
                    ->orWhereHas('product', fn ($pq) => $pq->where('user_id', $user->id));
            });
        }

        if ($request->filled('per_page')) {
            $paginated = $query->paginate(max(1, min(50, (int) $request->input('per_page'))));

            return response()->json([
                'data' => $paginated->items(),
                'meta' => [
                    'current_page' => $paginated->currentPage(),
                    'last_page' => $paginated->lastPage(),
                    'total' => $paginated->total(),
                ],
            ]);
        }

        return response()->json([
            'data' => $query->get(),
        ]);
    }

    public function store(StoreOrderRequest $request)
    {
        $data = $request->validated();

        $order = DB::transaction(function () use ($data, $request) {
            $product = Product::lockForUpdate()->findOrFail($data['product_id']);

            return $this->orderService->createOrderForProduct(
                $request->user(),
                $product,
                (int) $data['quantity'],
                ['shipping_address' => $data['shipping_address']]
            );
        });

        RealtimeBroadcaster::touch('order_created', "Pesanan baru #{$order->id}");

        return response()->json([
            'message' => 'Pesanan berhasil dibuat',
            'data' => $order->load(['product:id,name,category,price,unit', 'buyer:id,name']),
        ], 201);
    }

    public function updateStatus(int $id, UpdateOrderStatusRequest $request)
    {
        $order = Order::with('product')->findOrFail($id);
        $user = $request->user();

        abort_unless(
            ProductOwnership::allows($user->id, $order->product?->user_id, $user->role),
            403,
            'Status pesanan hanya dapat diubah oleh penjual produk atau admin.'
        );

        $data = $request->validated();

        if ($data['status'] === 'cancelled') {
            $order = $this->orderService->cancelOrder($order);
        } else {
            $payload = ['status' => $data['status']];
            if ($data['status'] === 'shipped') {
                $payload['courier'] = $data['courier'] ?? $order->courier;
                $payload['tracking_number'] = $data['tracking_number'] ?? $order->tracking_number;
            }
            if ($data['status'] === 'completed') {
                $payload['completed_at'] = now();
            }

            $order->update($payload);

            if (in_array($data['status'], ['paid', 'completed'], true)) {
                $this->orderService->settleLedger($order);
            }
        }

        RealtimeBroadcaster::touch('order_updated', "Status pesanan #{$order->id} diubah menjadi {$order->status}");

        return response()->json([
            'message' => 'Status pesanan berhasil diperbarui',
            'data' => $order->fresh(['product:id,name,category,price,unit', 'buyer:id,name']),
        ]);
    }

    public function cancel(int $id, Request $request)
    {
        $order = Order::with('product')->findOrFail($id);
        $user = $request->user();

        $isBuyer = $order->buyer_id === $user->id;
        $isSellerOrAdmin = ProductOwnership::allows($user->id, $order->product?->user_id, $user->role);

        abort_unless($isBuyer || $isSellerOrAdmin, 403, 'Anda tidak berhak membatalkan pesanan ini.');

        if ($isBuyer && ! $isSellerOrAdmin && $order->status !== 'pending') {
            throw ValidationException::withMessages([
                'status' => ['Pembeli hanya dapat membatalkan pesanan yang masih berstatus pending.'],
            ]);
        }

        $cancelled = $this->orderService->cancelOrder($order);
        RealtimeBroadcaster::touch('order_cancelled', "Pesanan #{$cancelled->id} dibatalkan & stok dikembalikan");

        return response()->json([
            'message' => 'Pesanan dibatalkan dan stok produk telah dikembalikan.',
            'data' => $cancelled->load(['product:id,name,category,price,unit', 'buyer:id,name']),
        ]);
    }

    public function complete(int $id, Request $request)
    {
        $order = Order::with('product')->findOrFail($id);

        abort_unless($order->buyer_id === $request->user()->id, 403, 'Hanya pembeli yang dapat mengonfirmasi penerimaan pesanan.');

        if ($order->status !== 'shipped') {
            throw ValidationException::withMessages([
                'status' => ['Pesanan hanya dapat diselesaikan setelah berstatus shipped.'],
            ]);
        }

        $order->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);

        $this->orderService->settleLedger($order);
        RealtimeBroadcaster::touch('order_completed', "Pesanan #{$order->id} selesai diterima pembeli");

        return response()->json([
            'message' => 'Pesanan dikonfirmasi selesai.',
            'data' => $order->fresh(['product:id,name,category,price,unit', 'buyer:id,name']),
        ]);
    }
}
