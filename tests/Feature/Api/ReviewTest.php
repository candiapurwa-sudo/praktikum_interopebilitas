<?php

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Laravel\Sanctum\Sanctum;

uses(LazilyRefreshDatabase::class);

it('mengizinkan pembeli memberi ulasan setelah pesanan berstatus completed dan menghitung rata-rata rating', function () {
    $seller = User::factory()->create(['role' => 'petani']);
    $buyer = User::factory()->create(['role' => 'pembeli']);

    $product = Product::create([
        'user_id' => $seller->id,
        'name' => 'Beras Pandan Wangi',
        'category' => 'hasil_pertanian',
        'price' => 18500,
        'stock' => 20,
        'unit' => 'kg',
    ]);

    $order = Order::create([
        'buyer_id' => $buyer->id,
        'product_id' => $product->id,
        'product_name' => 'Beras Pandan Wangi',
        'unit_price' => 18500,
        'quantity' => 2,
        'total_price' => 37000,
        'status' => 'completed',
        'shipping_address' => 'Jl. Merdeka 10',
    ]);

    Sanctum::actingAs($buyer, ['orders:read']);

    $this->postJson("/api/orders/{$order->id}/review", [
        'rating' => 5,
        'comment' => 'Beras pulen dan wangi!',
    ])->assertCreated()
        ->assertJsonPath('data.rating', 5);

    // Ulasan ganda untuk pesanan yang sama ditolak 422
    $this->postJson("/api/orders/{$order->id}/review", [
        'rating' => 4,
    ])->assertStatus(422);

    // Endpoint ulasan produk & katalog mengembalikan rata-rata rating
    $this->getJson("/api/products/{$product->id}/reviews")
        ->assertOk()
        ->assertJsonPath('average_rating', 5)
        ->assertJsonPath('reviews_count', 1);

    $this->getJson('/api/catalog')
        ->assertOk()
        ->assertJsonPath('data.0.average_rating', 5)
        ->assertJsonPath('data.0.reviews_count', 1);
});

it('menolak ulasan jika pesanan belum completed atau dilakukan oleh pengguna lain', function () {
    $seller = User::factory()->create(['role' => 'petani']);
    $buyer = User::factory()->create(['role' => 'pembeli']);
    $other = User::factory()->create(['role' => 'pembeli']);

    $product = Product::create([
        'user_id' => $seller->id,
        'name' => 'Sprayer Elektrik',
        'category' => 'alat_pertanian',
        'price' => 500000,
        'stock' => 5,
        'unit' => 'unit',
    ]);

    $pendingOrder = Order::create([
        'buyer_id' => $buyer->id,
        'product_id' => $product->id,
        'quantity' => 1,
        'total_price' => 500000,
        'status' => 'pending',
        'shipping_address' => 'Jl. Sawah 2',
    ]);

    Sanctum::actingAs($other, ['orders:read']);
    $this->postJson("/api/orders/{$pendingOrder->id}/review", ['rating' => 5])
        ->assertForbidden();

    Sanctum::actingAs($buyer, ['orders:read']);
    $this->postJson("/api/orders/{$pendingOrder->id}/review", ['rating' => 5])
        ->assertStatus(422)
        ->assertJsonValidationErrors(['status']);
});
