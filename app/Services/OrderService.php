<?php

namespace App\Services;

use App\Models\LedgerEntry;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Support\CommissionCalculator;
use App\Support\OrderCalculator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderService
{
    /**
     * Buat pesanan secara atomik dengan snapshot harga/nama produk dan cegah pembelian produk sendiri.
     */
    public function createOrderForProduct(User $buyer, Product $lockedProduct, int $quantity, array $meta): Order
    {
        if ($lockedProduct->user_id === $buyer->id) {
            throw ValidationException::withMessages([
                'product_id' => ["Anda tidak dapat membeli produk milik sendiri ({$lockedProduct->name})."],
            ]);
        }

        if (! OrderCalculator::hasEnoughStock($lockedProduct->stock, $quantity)) {
            throw ValidationException::withMessages([
                'quantity' => ["Stok {$lockedProduct->name} tidak mencukupi (tersisa {$lockedProduct->stock} {$lockedProduct->unit})."],
            ]);
        }

        $totalPrice = OrderCalculator::calculateTotal($lockedProduct->price, $quantity);
        $lockedProduct->decrement('stock', $quantity);

        return Order::create([
            'buyer_id' => $buyer->id,
            'product_id' => $lockedProduct->id,
            'product_name' => $lockedProduct->name,
            'unit_price' => $lockedProduct->price,
            'quantity' => $quantity,
            'total_price' => $totalPrice,
            'status' => 'pending',
            'shipping_address' => $meta['shipping_address'],
            'recipient_phone' => $meta['recipient_phone'] ?? $buyer->phone,
            'payment_method' => $meta['payment_method'] ?? 'qris',
        ]);
    }

    /**
     * Batalkan pesanan dan kembalikan stok produk secara atomik.
     */
    public function cancelOrder(Order $order): Order
    {
        return DB::transaction(function () use ($order) {
            $lockedOrder = Order::lockForUpdate()->findOrFail($order->id);

            if ($lockedOrder->status === 'cancelled') {
                return $lockedOrder;
            }

            if (in_array($lockedOrder->status, ['shipped', 'completed'], true)) {
                throw ValidationException::withMessages([
                    'status' => ['Pesanan yang sudah dikirim atau selesai tidak dapat dibatalkan.'],
                ]);
            }

            if ($lockedOrder->product_id) {
                Product::whereKey($lockedOrder->product_id)->increment('stock', $lockedOrder->quantity);
            }

            $lockedOrder->update([
                'status' => 'cancelled',
                'cancelled_at' => now(),
            ]);

            return $lockedOrder->fresh();
        });
    }

    /**
     * Catat pembagian hasil ke ledger secara idempoten (1 order = 1 ledger entry).
     */
    public function settleLedger(Order $order): ?LedgerEntry
    {
        $order->loadMissing('product');

        if (! $order->product) {
            return null;
        }

        $split = CommissionCalculator::split($order->total_price, $order->product->category);

        return LedgerEntry::firstOrCreate(
            ['order_id' => $order->id],
            [
                'seller_id' => $order->product->user_id,
                'gross_amount' => $split['gross_amount'],
                'platform_fee' => $split['platform_fee'],
                'net_seller_amount' => $split['net_seller_amount'],
                'commission_rate' => $split['commission_rate'],
            ]
        );
    }
}
