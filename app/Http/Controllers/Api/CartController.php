<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CheckoutRequest;
use App\Http\Requests\StoreCartItemRequest;
use App\Http\Requests\UpdateCartItemRequest;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\Voucher;
use App\Services\OrderService;
use App\Support\LogisticsCalculator;
use App\Support\OrderCalculator;
use App\Support\RealtimeBroadcaster;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CartController extends Controller
{
    public function __construct(private readonly OrderService $orderService) {}

    public function index(Request $request)
    {
        $items = CartItem::with('product.seller:id,name,store_name,store_verified')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        $hasWarnings = false;

        $formatted = $items->map(function (CartItem $item) use (&$hasWarnings) {
            $product = $item->product;
            $unitPrice = $product ? $product->effectiveUnitPrice($item->quantity) : 0;
            $availableStock = $product?->stock ?? 0;
            $insufficient = $availableStock < $item->quantity;

            if ($insufficient) {
                $hasWarnings = true;
            }

            return [
                'id' => $item->id,
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'unit_price' => $unitPrice,
                'base_price' => $product?->price ?? 0,
                'subtotal' => $unitPrice * $item->quantity,
                'available_stock' => $availableStock,
                'is_stock_insufficient' => $insufficient,
                'product' => $product,
            ];
        });

        return response()->json([
            'data' => $formatted,
            'total_items' => $items->sum('quantity'),
            'grand_total' => $formatted->sum('subtotal'),
            'has_warnings' => $hasWarnings,
        ]);
    }

    public function estimateLogistics(Request $request)
    {
        $data = $request->validate([
            'cart_item_ids' => ['required', 'array', 'min:1'],
            'cart_item_ids.*' => ['integer', 'exists:cart_items,id'],
            'destination_province' => ['nullable', 'string', 'max:80'],
            'logistics_mode' => ['nullable', 'in:standard,instant'],
        ]);

        $items = CartItem::with('product')
            ->where('user_id', $request->user()->id)
            ->whereIn('id', $data['cart_item_ids'])
            ->get();

        $province = $data['destination_province'] ?? 'Jawa Barat';
        $mode = $data['logistics_mode'] ?? 'standard';
        $hasHeavy = $items->contains(fn ($i) => $i->product?->shipping_type === 'kargo_truk');
        $totalWeight = $items->sum(fn ($i) => ($i->product?->weight_kg ?? 1) * $i->quantity);
        $subtotal = $items->sum(fn ($i) => ($i->product ? $i->product->effectiveUnitPrice($i->quantity) : 0) * $i->quantity);

        return response()->json([
            'data' => LogisticsCalculator::estimate($hasHeavy ? 'kargo_truk' : 'reguler_instan', $totalWeight, $subtotal, $province, $mode),
        ]);
    }

    public function store(StoreCartItemRequest $request)
    {
        $data = $request->validated();
        $userId = $request->user()->id;
        $product = Product::findOrFail($data['product_id']);

        if ($product->user_id === $userId) {
            throw ValidationException::withMessages([
                'product_id' => ['Anda tidak dapat memasukkan produk milik sendiri ke keranjang.'],
            ]);
        }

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

            $voucher = ! empty($data['voucher_code'])
                ? Voucher::where('code', strtoupper(trim($data['voucher_code'])))->first()
                : null;

            $createdOrders = [];
            $province = $data['destination_province'] ?? 'Jawa Barat';
            $mode = $data['logistics_mode'] ?? 'standard';

            foreach ($cartItems as $idx => $item) {
                $product = Product::lockForUpdate()->findOrFail($item->product_id);
                $itemSubtotal = $product->effectiveUnitPrice($item->quantity) * $item->quantity;
                $logistics = LogisticsCalculator::estimate(
                    $product->shipping_type ?? 'reguler_instan',
                    ($product->weight_kg ?? 1) * $item->quantity,
                    $itemSubtotal,
                    $province,
                    $mode
                );
                $discount = ($idx === 0 && $voucher) ? $voucher->calculateDiscount($itemSubtotal) : 0;

                if (($data['payment_method'] ?? 'qris') === 'paylater_tani') {
                    $projected = $itemSubtotal + $logistics['shipping_cost'] + $logistics['insurance_cost'] - $discount;
                    if ($projected > ($user->paylater_limit ?? 0)) {
                        throw ValidationException::withMessages([
                            'payment_method' => ['Limit PayLater Tani tidak mencukupi. Silakan verifikasi KYC atau pilih metode lain.'],
                        ]);
                    }
                }

                $order = $this->orderService->createOrderForProduct($user, $product, $item->quantity, [
                    'shipping_address' => $shippingAddress,
                    'recipient_phone' => $data['recipient_phone'] ?? $user->phone,
                    'payment_method' => $data['payment_method'] ?? 'qris',
                    'shipping_cost' => $logistics['shipping_cost'],
                    'insurance_cost' => $logistics['insurance_cost'],
                    'voucher_code' => $discount > 0 ? $voucher->code : null,
                    'discount_amount' => $discount,
                ]);

                $createdOrders[] = $order->load(['product:id,name,category,price,unit,image', 'buyer:id,name']);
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
