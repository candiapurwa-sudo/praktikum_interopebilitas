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

        $unitPrice = $lockedProduct->effectiveUnitPrice($quantity);
        $subtotal = OrderCalculator::calculateTotal($unitPrice, $quantity);
        $shipping = (int) ($meta['shipping_cost'] ?? 0);
        $insurance = (int) ($meta['insurance_cost'] ?? 0);
        $discount = (int) ($meta['discount_amount'] ?? 0);
        $totalPrice = max(0, $subtotal + $shipping + $insurance - $discount);

        $lockedProduct->decrement('stock', $quantity);

        return Order::create([
            'buyer_id' => $buyer->id,
            'product_id' => $lockedProduct->id,
            'product_name' => $lockedProduct->name,
            'unit_price' => $unitPrice,
            'variant_selected' => $meta['variant_selected'] ?? null,
            'quantity' => $quantity,
            'total_price' => $totalPrice,
            'shipping_cost' => $shipping,
            'insurance_cost' => $insurance,
            'voucher_code' => $meta['voucher_code'] ?? null,
            'discount_amount' => $discount,
            'status' => 'pending',
            'escrow_status' => 'held',
            'shipping_address' => $meta['shipping_address'],
            'recipient_phone' => $meta['recipient_phone'] ?? $buyer->phone,
            'payment_method' => $meta['payment_method'] ?? 'qris',
        ]);
    }

    /**
     * Batalkan pesanan dan kembalikan stok produk secara atomik.
     */
    public function cancelOrder(Order $order, bool $forceDisputeRefund = false): Order
    {
        return DB::transaction(function () use ($order, $forceDisputeRefund) {
            $lockedOrder = Order::lockForUpdate()->findOrFail($order->id);

            if ($lockedOrder->status === 'cancelled') {
                return $lockedOrder;
            }

            if (! $forceDisputeRefund && in_array($lockedOrder->status, ['shipped', 'completed'], true)) {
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

        if ($order->escrow_status === 'held') {
            $order->update(['escrow_status' => 'released']);
        }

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
