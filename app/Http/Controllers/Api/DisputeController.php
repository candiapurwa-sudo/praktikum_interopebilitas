<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Dispute;
use App\Models\Order;
use App\Support\RealtimeBroadcaster;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class DisputeController extends Controller
{
    public function store(int $orderId, Request $request)
    {
        $order = Order::with('dispute')->findOrFail($orderId);

        abort_unless($order->buyer_id === $request->user()->id, 403, 'Hanya pembeli pesanan ini yang dapat mengajukan komplain.');

        if (! in_array($order->status, ['shipped', 'completed'], true)) {
            throw ValidationException::withMessages([
                'status' => ['Komplain hanya dapat diajukan untuk pesanan berstatus Dikirim atau Sudah Tiba.'],
            ]);
        }

        if ($order->dispute) {
            throw ValidationException::withMessages([
                'order_id' => ['Komplain untuk pesanan ini sudah terdaftar.'],
            ]);
        }

        $data = $request->validate([
            'reason' => ['required', 'string', 'min:3', 'max:120'],
            'description' => ['required', 'string', 'min:10', 'max:1000'],
        ]);

        $dispute = Dispute::create([
            'order_id' => $order->id,
            'buyer_id' => $request->user()->id,
            'reason' => $data['reason'],
            'description' => $data['description'],
            'status' => 'open',
        ]);

        RealtimeBroadcaster::touch('dispute_opened', "Komplain baru pada pesanan #{$order->id}");

        return response()->json([
            'message' => 'Komplain berhasil diajukan ke Pusat Resolusi Admin.',
            'data' => $dispute,
        ], 201);
    }
}
