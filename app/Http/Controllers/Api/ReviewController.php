<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Support\RealtimeBroadcaster;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ReviewController extends Controller
{
    public function forProduct(int $id)
    {
        $product = Product::findOrFail($id);
        $reviews = Review::with('user:id,name,avatar')
            ->where('product_id', $product->id)
            ->latest()
            ->get();

        return response()->json([
            'data' => $reviews,
            'average_rating' => $reviews->count() ? round($reviews->avg('rating'), 1) : 0,
            'reviews_count' => $reviews->count(),
        ]);
    }

    public function store(int $orderId, Request $request)
    {
        $order = Order::with('review')->findOrFail($orderId);

        abort_unless($order->buyer_id === $request->user()->id, 403, 'Hanya pembeli pesanan ini yang dapat memberi ulasan.');

        if ($order->status !== 'completed') {
            throw ValidationException::withMessages([
                'status' => ['Ulasan hanya dapat diberikan setelah pesanan berstatus Sudah Tiba (completed).'],
            ]);
        }

        if ($order->review) {
            throw ValidationException::withMessages([
                'order_id' => ['Pesanan ini sudah pernah diberi ulasan.'],
            ]);
        }

        $data = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        $review = Review::create([
            'order_id' => $order->id,
            'product_id' => $order->product_id,
            'user_id' => $request->user()->id,
            'rating' => $data['rating'],
            'comment' => $data['comment'] ?? null,
        ]);

        RealtimeBroadcaster::touch('review_created', "Ulasan baru ({$review->rating}★) ditambahkan");

        return response()->json([
            'message' => 'Terima kasih atas ulasan Anda!',
            'data' => $review->load('user:id,name,avatar'),
        ], 201);
    }
}
