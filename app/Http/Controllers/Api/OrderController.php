<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderStatusRequest;
use App\Models\Order;
use App\Models\Product;
use App\Support\OrderCalculator;
use App\Support\ProductOwnership;
use App\Support\RealtimeBroadcaster;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $query = Order::with(['product:id,user_id,name,category,price,unit', 'buyer:id,name,email'])
            ->latest();

        if (! $user->isAdmin()) {
            $query->where(function ($q) use ($user) {
                $q->where('buyer_id', $user->id)
                    ->orWhereHas('product', fn ($pq) => $pq->where('user_id', $user->id));
            });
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

            if (! OrderCalculator::hasEnoughStock($product->stock, $data['quantity'])) {
                throw ValidationException::withMessages([
                    'quantity' => ["Stok tidak mencukupi. Sisa stok saat ini: {$product->stock} {$product->unit}."],
                ]);
            }

            $totalPrice = OrderCalculator::calculateTotal($product->price, $data['quantity']);

            $product->decrement('stock', $data['quantity']);

            return Order::create([
                'buyer_id' => $request->user()->id,
                'product_id' => $product->id,
                'quantity' => $data['quantity'],
                'total_price' => $totalPrice,
                'status' => 'pending',
                'shipping_address' => $data['shipping_address'],
            ]);
        });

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

        $order->update($request->validated());

        RealtimeBroadcaster::touch('order_updated', "Status pesanan #{$order->id} diubah menjadi {$order->status}");

        return response()->json([
            'message' => 'Status pesanan berhasil diperbarui',
            'data' => $order->fresh(['product:id,name,category,price,unit', 'buyer:id,name']),
        ]);
    }
}
