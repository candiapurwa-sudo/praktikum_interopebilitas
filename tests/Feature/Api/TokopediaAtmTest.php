<?php

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Laravel\Sanctum\Sanctum;

uses(LazilyRefreshDatabase::class);

it('dapat menambah dan menghapus produk favorit melalui wishlist toggle', function () {
    $seller = User::factory()->create(['role' => 'petani']);
    $buyer = User::factory()->create(['role' => 'pembeli']);
    $product = Product::create([
        'user_id' => $seller->id,
        'name' => 'Traktor Mini',
        'category' => 'alat_pertanian',
        'price' => 14500000,
        'original_price' => 15800000,
        'stock' => 4,
        'unit' => 'unit',
    ]);

    Sanctum::actingAs($buyer);

    $this->postJson('/api/wishlist/toggle', ['product_id' => $product->id])
        ->assertOk()
        ->assertJsonPath('wishlisted', true);

    $this->getJson('/api/wishlist')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('product_ids.0', $product->id);

    $this->postJson('/api/wishlist/toggle', ['product_id' => $product->id])
        ->assertOk()
        ->assertJsonPath('wishlisted', false);
});

it('menghitung persentase diskon, jumlah terjual, dan memfilter etalase toko penjual', function () {
    $sellerA = User::factory()->create(['role' => 'petani']);
    $sellerB = User::factory()->create(['role' => 'petani']);
    $buyer = User::factory()->create(['role' => 'pembeli']);

    $pA = Product::create([
        'user_id' => $sellerA->id,
        'name' => 'Beras Organik',
        'category' => 'hasil_pertanian',
        'price' => 18000,
        'original_price' => 20000,
        'stock' => 50,
        'unit' => 'kg',
    ]);
    Product::create([
        'user_id' => $sellerB->id,
        'name' => 'Cabai Merah',
        'category' => 'hasil_pertanian',
        'price' => 40000,
        'stock' => 20,
        'unit' => 'kg',
    ]);

    Order::create([
        'buyer_id' => $buyer->id,
        'product_id' => $pA->id,
        'quantity' => 5,
        'total_price' => 90000,
        'status' => 'paid',
        'shipping_address' => 'Jl. Merdeka 1',
    ]);

    $this->getJson("/api/catalog?seller_id={$sellerA->id}")
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.discount_percent', 10)
        ->assertJsonPath('data.0.sold_count', 5);
});

it('dapat mengirim dan membaca diskusi tanya penjual pada produk', function () {
    $seller = User::factory()->create(['role' => 'petani']);
    $buyer = User::factory()->create(['role' => 'pembeli']);
    $product = Product::create([
        'user_id' => $seller->id,
        'name' => 'Sprayer Elektrik',
        'category' => 'alat_pertanian',
        'price' => 580000,
        'stock' => 10,
        'unit' => 'unit',
    ]);

    Sanctum::actingAs($buyer);
    $this->postJson("/api/products/{$product->id}/questions", [
        'message' => 'Apakah baterai tahan 6 jam?',
    ])->assertCreated();

    $this->getJson("/api/products/{$product->id}/questions")
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.message', 'Apakah baterai tahan 6 jam?');
});
