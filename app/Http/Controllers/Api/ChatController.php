<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ChatMessage;
use App\Models\User;
use App\Support\RealtimeBroadcaster;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ChatController extends Controller
{
    public function conversations(Request $request)
    {
        $userId = $request->user()->id;

        $messages = ChatMessage::with([
            'sender:id,name,role,avatar,store_name',
            'receiver:id,name,role,avatar,store_name',
            'product:id,name,price,image,unit',
        ])
            ->where(fn ($q) => $q->where('sender_id', $userId)->orWhere('receiver_id', $userId))
            ->latest()
            ->get();

        $peers = [];
        foreach ($messages as $msg) {
            $peer = $msg->sender_id === $userId ? $msg->receiver : $msg->sender;
            if (! $peer || isset($peers[$peer->id])) {
                continue;
            }
            $peers[$peer->id] = [
                'peer' => $peer,
                'last_message' => $msg->message,
                'last_at' => $msg->created_at?->diffForHumans(),
                'unread_count' => ChatMessage::where('sender_id', $peer->id)
                    ->where('receiver_id', $userId)
                    ->where('is_read', false)
                    ->count(),
            ];
        }

        return response()->json([
            'data' => array_values($peers),
        ]);
    }

    public function thread(int $peerId, Request $request)
    {
        $userId = $request->user()->id;
        User::findOrFail($peerId);

        ChatMessage::where('sender_id', $peerId)
            ->where('receiver_id', $userId)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        $messages = ChatMessage::with(['sender:id,name,role,avatar', 'product:id,name,price,image,unit'])
            ->where(function ($q) use ($userId, $peerId) {
                $q->where(fn ($a) => $a->where('sender_id', $userId)->where('receiver_id', $peerId))
                    ->orWhere(fn ($b) => $b->where('sender_id', $peerId)->where('receiver_id', $userId));
            })
            ->orderBy('id')
            ->get();

        return response()->json(['data' => $messages]);
    }

    public function send(Request $request)
    {
        $data = $request->validate([
            'receiver_id' => ['required', 'integer', 'exists:users,id'],
            'product_id' => ['nullable', 'integer', 'exists:products,id'],
            'message' => ['required', 'string', 'min:1', 'max:1000'],
            'offer_price' => ['nullable', 'integer', 'min:100'],
            'offer_qty' => ['nullable', 'integer', 'min:1'],
        ]);

        abort_if((int) $data['receiver_id'] === $request->user()->id, 422, 'Tidak dapat mengirim pesan ke diri sendiri.');

        $hasOffer = ! empty($data['offer_price']);

        $msg = ChatMessage::create([
            'sender_id' => $request->user()->id,
            'receiver_id' => $data['receiver_id'],
            'product_id' => $data['product_id'] ?? null,
            'offer_price' => $data['offer_price'] ?? null,
            'offer_qty' => $data['offer_qty'] ?? null,
            'offer_status' => $hasOffer ? 'pending' : 'none',
            'message' => $data['message'],
        ]);

        RealtimeBroadcaster::touch('chat_message', 'Pesan baru masuk di Live Chat');

        return response()->json([
            'message' => 'Pesan terkirim.',
            'data' => $msg->load(['sender:id,name,role,avatar', 'product:id,name,price,image,unit']),
        ], 201);
    }

    public function respondOffer(int $id, Request $request)
    {
        $msg = ChatMessage::findOrFail($id);
        abort_unless($msg->receiver_id === $request->user()->id, 403, 'Hanya penerima penawaran yang dapat merespons.');

        $data = $request->validate([
            'offer_status' => ['required', Rule::in(['accepted', 'rejected'])],
        ]);

        $msg->update(['offer_status' => $data['offer_status']]);
        RealtimeBroadcaster::touch('rfq_updated', "Penawaran RFQ #{$msg->id} {$data['offer_status']}");

        return response()->json([
            'message' => "Penawaran {$data['offer_status']}.",
            'data' => $msg->fresh(['sender:id,name,role,avatar', 'product:id,name,price,image,unit']),
        ]);
    }
}
