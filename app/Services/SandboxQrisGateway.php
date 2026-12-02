<?php

namespace App\Services;

use App\Contracts\PaymentGatewayInterface;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Str;

class SandboxQrisGateway implements PaymentGatewayInterface
{
    public function createQrisPayment(Order $order): Payment
    {
        if ($existing = $order->payment()->where('status', 'pending')->first()) {
            if ($existing->expires_at && $existing->expires_at->isFuture()) {
                return $existing;
            }
            $existing->update(['status' => 'expired']);
        }

        $ref = 'TN-QRIS-'.strtoupper(Str::random(10));
        $payload = sprintf(
            '00020101021226380014ID.CO.TANINIAGA520454995303360540%d5802ID5909TANINIAGA62160512%s6304',
            $order->total_price,
            $ref
        );

        return Payment::create([
            'order_id' => $order->id,
            'reference_id' => $ref,
            'method' => 'qris',
            'amount' => $order->total_price,
            'status' => 'pending',
            'qris_payload' => $payload,
            'expires_at' => now()->addMinutes(15),
        ]);
    }
}
