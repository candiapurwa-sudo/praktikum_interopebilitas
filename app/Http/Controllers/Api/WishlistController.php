<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Wishlist;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index(Request $request)
    {
        $items = Wishlist::with('product.seller:id,name,role')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return response()->json([
            'data' => $items,
            'product_ids' => $items->pluck('product_id')->values(),
        ]);
    }

    public function toggle(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
        ]);

        $userId = $request->user()->id;
        $existing = Wishlist::where('user_id', $userId)
            ->where('product_id', $data['product_id'])
            ->first();

        if ($existing) {
            $existing->delete();
            $wishlisted = false;
        } else {
            Wishlist::create([
                'user_id' => $userId,
                'product_id' => $data['product_id'],
            ]);
            $wishlisted = true;
        }

        return response()->json([
            'message' => $wishlisted ? 'Produk ditambahkan ke Favorit.' : 'Produk dihapus dari Favorit.',
            'wishlisted' => $wishlisted,
        ]);
    }
}
