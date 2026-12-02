<?php

namespace App\Http\Controllers\Api;

use App\Contracts\PaymentGatewayInterface;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Services\OrderService;
use App\Support\RealtimeBroadcaster;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PaymentController extends Controller
{
    public function __construct(
        private readonly PaymentGatewayInterface $gateway,
        private readonly OrderService $orderService,
    ) {}

    public function createQris(Request $request)
    {
        $data = $request->validate([
            'order_id' => ['required', 'integer', 'exists:orders,id'],
        ]);

        $order = Order::findOrFail($data['order_id']);
        abort_unless($order->buyer_id === $request->user()->id, 403, 'Anda hanya dapat membayar pesanan sendiri.');

        if ($order->status !== 'pending') {
            throw ValidationException::withMessages([
                'order_id' => ['Pembayaran QRIS hanya tersedia untuk pesanan berstatus pending.'],
            ]);
        }

        $payment = $this->gateway->createQrisPayment($order);

        return response()->json([
            'message' => 'QRIS dinamis berhasil dibuat',
            'data' => $payment,
        ], 201);
    }

    public function webhook(Request $request)
    {
        $data = $request->validate([
            'reference_id' => ['required', 'string', 'exists:payments,reference_id'],
            'idempotency_key' => ['required', 'string', 'max:100'],
            'status' => ['required', 'string', 'in:paid,failed,expired'],
        ]);

        $result = DB::transaction(function () use ($data) {
            if ($existing = Payment::where('idempotency_key', $data['idempotency_key'])->first()) {
                return [
                    'already_processed' => true,
                    'payment' => $existing->load('order'),
                ];
            }

            $payment = Payment::lockForUpdate()->where('reference_id', $data['reference_id'])->firstOrFail();

            if ($payment->status === 'paid') {
                return [
                    'already_processed' => true,
                    'payment' => $payment->load('order'),
                ];
            }

            $payment->update([
                'status' => $data['status'],
                'idempotency_key' => $data['idempotency_key'],
                'paid_at' => $data['status'] === 'paid' ? now() : null,
            ]);

            if ($data['status'] === 'paid') {
                $order = Order::lockForUpdate()->findOrFail($payment->order_id);
                if ($order->status === 'pending') {
                    $order->update(['status' => 'paid']);
                    $this->orderService->settleLedger($order);
                }
            }

            return [
                'already_processed' => false,
                'payment' => $payment->fresh('order'),
            ];
        });

        if (! $result['already_processed'] && $data['status'] === 'paid') {
            RealtimeBroadcaster::touch('payment_settled', "Pembayaran {$data['reference_id']} lunas via QRIS");
        }

        return response()->json([
            'message' => $result['already_processed'] ? 'Webhook sudah diproses sebelumnya (idempoten).' : 'Webhook pembayaran berhasil diproses.',
            'already_processed' => $result['already_processed'],
            'data' => $result['payment'],
        ]);
    }
}
