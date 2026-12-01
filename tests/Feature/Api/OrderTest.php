<?php

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Laravel\Sanctum\Sanctum;

uses(LazilyRefreshDatabase::class);

it('membuat pesanan baru, menghitung total harga, dan mengurangi stok produk', function () {
    $seller = User::factory()->create(['role' => 'petani']);
    $buyer = User::factory()->create(['role' => 'pembeli']);

    $product = Product::create([
        'user_id' => $seller->id,
        'name' => 'Beras Organik Cianjur',
        'category' => 'hasil_pertanian',
        'price' => 18500,
        'stock' => 20,
        'unit' => 'kg',
    ]);

    Sanctum::actingAs($buyer, ['orders:create', 'orders:read']);

    $response = $this->postJson('/api/orders', [
        'product_id' => $product->id,
        'quantity' => 4,
        'shipping_address' => 'Jl. Merdeka No. 10, Bandung',
    ]);

    $response->assertCreated()
        ->assertJsonPath('data.total_price', 74000)
        ->assertJsonPath('data.status', 'pending');

    expect($product->fresh()->stock)->toBe(16);
});

it('menolak pesanan jika stok tidak mencukupi', function () {
    $seller = User::factory()->create(['role' => 'petani']);
    $buyer = User::factory()->create(['role' => 'pembeli']);

    $product = Product::create([
        'user_id' => $seller->id,
        'name' => 'Traktor Mini',
        'category' => 'alat_pertanian',
        'price' => 14500000,
        'stock' => 1,
        'unit' => 'unit',
    ]);

    Sanctum::actingAs($buyer, ['orders:create']);

    $this->postJson('/api/orders', [
        'product_id' => $product->id,
        'quantity' => 3,
        'shipping_address' => 'Jl. Raya Subang No. 5',
    ])->assertStatus(422)
        ->assertJsonValidationErrors(['quantity']);
});

it('mengizinkan penjual memperbarui status pesanan dan menolak pembeli', function () {
    $seller = User::factory()->create(['role' => 'petani']);
    $buyer = User::factory()->create(['role' => 'pembeli']);

    $product = Product::create([
        'user_id' => $seller->id,
        'name' => 'Cabai Merah Keriting',
        'category' => 'hasil_pertanian',
        'price' => 42000,
        'stock' => 50,
        'unit' => 'kg',
    ]);

    $order = Order::create([
        'buyer_id' => $buyer->id,
        'product_id' => $product->id,
        'quantity' => 2,
        'total_price' => 84000,
        'status' => 'pending',
        'shipping_address' => 'Jl. Kebun Raya No. 8',
    ]);

    Sanctum::actingAs($buyer, ['orders:update']);
    $this->patchJson("/api/orders/{$order->id}/status", ['status' => 'paid'])
        ->assertForbidden();

    Sanctum::actingAs($seller, ['orders:update']);
    $this->patchJson("/api/orders/{$order->id}/status", ['status' => 'paid'])
        ->assertOk()
        ->assertJsonPath('data.status', 'paid');
});
