<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CheckoutRequest;
use App\Http\Requests\StoreCartItemRequest;
use App\Http\Requests\UpdateCartItemRequest;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\Product;
use App\Support\OrderCalculator;
use App\Support\RealtimeBroadcaster;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $items = CartItem::with('product.seller:id,name')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        $formatted = $items->map(function (CartItem $item) {
            $price = $item->product?->price ?? 0;

            return [
                'id' => $item->id,
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'subtotal' => $price * $item->quantity,
                'product' => $item->product,
            ];
        });

        return response()->json([
            'data' => $formatted,
            'total_items' => $items->sum('quantity'),
            'grand_total' => $formatted->sum('subtotal'),
        ]);
    }

    public function store(StoreCartItemRequest $request)
    {
        $data = $request->validated();
        $userId = $request->user()->id;
        $product = Product::findOrFail($data['product_id']);

        $existing = CartItem::where('user_id', $userId)
            ->where('product_id', $product->id)
            ->first();

        $newQty = ($existing?->quantity ?? 0) + $data['quantity'];

        if (! OrderCalculator::hasEnoughStock($product->stock, $newQty)) {
            throw ValidationException::withMessages([
                'quantity' => ["Stok tidak mencukupi. Maksimal tersedia: {$product->stock} {$product->unit}."],
            ]);
        }

        $item = CartItem::updateOrCreate(
            ['user_id' => $userId, 'product_id' => $product->id],
            ['quantity' => $newQty]
        );

        return response()->json([
            'message' => 'Produk ditambahkan ke keranjang',
            'data' => $item->load('product'),
        ], 201);
    }

    public function update(int $id, UpdateCartItemRequest $request)
    {
        $item = CartItem::with('product')->findOrFail($id);
        abort_unless($item->user_id === $request->user()->id, 403, 'Akses keranjang ditolak.');

        $qty = $request->validated()['quantity'];
        if (! OrderCalculator::hasEnoughStock($item->product->stock, $qty)) {
            throw ValidationException::withMessages([
                'quantity' => ["Stok tidak mencukupi. Sisa stok: {$item->product->stock} {$item->product->unit}."],
            ]);
        }

        $item->update(['quantity' => $qty]);

        return response()->json([
            'message' => 'Jumlah keranjang diperbarui',
            'data' => $item->fresh('product'),
        ]);
    }

    public function destroy(int $id, Request $request)
    {
        $item = CartItem::findOrFail($id);
        abort_unless($item->user_id === $request->user()->id, 403, 'Akses keranjang ditolak.');

        $item->delete();

        return response()->json([
            'message' => 'Item dihapus dari keranjang',
        ]);
    }

    public function checkout(CheckoutRequest $request)
    {
        $user = $request->user();
        $data = $request->validated();

        $orders = DB::transaction(function () use ($user, $data) {
            $shippingAddress = $data['shipping_address'] ?? $user->address;
            if (empty($shippingAddress)) {
                throw ValidationException::withMessages([
                    'shipping_address' => ['Alamat pengiriman belum diisi di Profil. Silakan lengkapi alamat di menu Profil terlebih dahulu.'],
                ]);
            }

            $query = CartItem::where('user_id', $user->id);

            if (! empty($data['cart_item_ids'])) {
                $query->whereIn('id', $data['cart_item_ids']);
            }

            $cartItems = $query->get();

            if ($cartItems->isEmpty()) {
                throw ValidationException::withMessages([
                    'cart' => ['Pilih minimal satu barang di keranjang untuk di-checkout.'],
                ]);
            }

            $createdOrders = [];

            foreach ($cartItems as $item) {
                $product = Product::lockForUpdate()->findOrFail($item->product_id);

                if (! OrderCalculator::hasEnoughStock($product->stock, $item->quantity)) {
                    throw ValidationException::withMessages([
                        'quantity' => ["Stok {$product->name} tidak mencukupi (tersisa {$product->stock} {$product->unit})."],
                    ]);
                }

                $totalPrice = OrderCalculator::calculateTotal($product->price, $item->quantity);
                $product->decrement('stock', $item->quantity);

                $createdOrders[] = Order::create([
                    'buyer_id' => $user->id,
                    'product_id' => $product->id,
                    'quantity' => $item->quantity,
                    'total_price' => $totalPrice,
                    'status' => 'pending',
                    'shipping_address' => $shippingAddress,
                    'recipient_phone' => $data['recipient_phone'] ?? $user->phone,
                    'payment_method' => $data['payment_method'] ?? 'transfer',
                ])->load(['product:id,name,category,price,unit,image', 'buyer:id,name']);
            }

            CartItem::where('user_id', $user->id)
                ->whereIn('id', $cartItems->pluck('id'))
                ->delete();

            return $createdOrders;
        });

        RealtimeBroadcaster::touch('checkout_completed', 'Checkout baru selesai & stok produk diperbarui');

        return response()->json([
            'message' => 'Checkout berhasil! Pesanan sedang diproses.',
            'data' => $orders,
        ], 201);
    }
}
