<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Dispute;
use App\Models\LedgerEntry;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Withdrawal;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function __construct(private readonly OrderService $orderService) {}

    public function dashboard(Request $request)
    {
        abort_unless($request->user()->isAdmin(), 403, 'Akses khusus Super Admin.');

        return response()->json([
            'kyc_requests' => User::whereIn('kyc_status', ['pending', 'verified'])
                ->select('id', 'name', 'email', 'role', 'store_name', 'kyc_status', 'kyc_document', 'store_verified')
                ->latest()
                ->get(),
            'products' => Product::with('seller:id,name,store_name')
                ->select('id', 'user_id', 'name', 'category', 'price', 'stock', 'moderation_status')
                ->latest()
                ->get(),
            'disputes' => Dispute::with(['order:id,product_name,total_price,status,escrow_status', 'buyer:id,name'])
                ->latest()
                ->get(),
            'withdrawals' => Withdrawal::with('seller:id,name,store_name')
                ->latest()
                ->get(),
            'escrow_held_total' => (int) Order::where('escrow_status', 'held')
                ->whereIn('status', ['paid', 'shipped'])
                ->sum('total_price'),
            'escrow_ledger' => LedgerEntry::with(['order:id,product_name,status,escrow_status', 'seller:id,name,store_name'])
                ->latest()
                ->limit(10)
                ->get(),
        ]);
    }

    public function verifyKyc(int $userId, Request $request)
    {
        abort_unless($request->user()->isAdmin(), 403, 'Akses khusus Super Admin.');

        $data = $request->validate([
            'status' => ['required', Rule::in(['verified', 'rejected'])],
        ]);

        $target = User::findOrFail($userId);
        $isVerified = $data['status'] === 'verified';

        $target->update([
            'kyc_status' => $data['status'],
            'store_verified' => $isVerified,
            'paylater_limit' => $isVerified ? max(25000000, $target->paylater_limit) : 0,
        ]);

        return response()->json([
            'message' => "Status KYC {$target->name} diubah menjadi {$data['status']}.",
            'data' => $target->fresh(),
        ]);
    }

    public function moderateProduct(int $productId, Request $request)
    {
        abort_unless($request->user()->isAdmin(), 403, 'Akses khusus Super Admin.');

        $data = $request->validate([
            'moderation_status' => ['required', Rule::in(['approved', 'rejected'])],
        ]);

        $product = Product::findOrFail($productId);
        $product->update($data);

        return response()->json([
            'message' => "Moderasi produk {$product->name}: {$data['moderation_status']}.",
            'data' => $product->fresh(),
        ]);
    }

    public function resolveDispute(int $disputeId, Request $request)
    {
        abort_unless($request->user()->isAdmin(), 403, 'Akses khusus Super Admin.');

        $data = $request->validate([
            'status' => ['required', Rule::in(['resolved_refund', 'resolved_release', 'rejected'])],
            'resolution_note' => ['required', 'string', 'min:5', 'max:500'],
        ]);

        $dispute = Dispute::with('order')->findOrFail($disputeId);
        $order = $dispute->order;

        if ($data['status'] === 'resolved_refund' && $order) {
            $order = $this->orderService->cancelOrder($order, true);
            $order->update(['escrow_status' => 'refunded']);
        } elseif ($data['status'] === 'resolved_release' && $order) {
            $order->update([
                'status' => 'completed',
                'escrow_status' => 'released',
                'completed_at' => now(),
            ]);
            $this->orderService->settleLedger($order);
        }

        $dispute->update([
            'status' => $data['status'],
            'resolution_note' => $data['resolution_note'],
            'resolved_by' => $request->user()->id,
        ]);

        return response()->json([
            'message' => 'Sengketa berhasil diselesaikan.',
            'data' => $dispute->fresh(['order', 'buyer:id,name']),
        ]);
    }
}
