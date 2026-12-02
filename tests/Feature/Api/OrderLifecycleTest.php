<?php

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Laravel\Sanctum\Sanctum;

uses(LazilyRefreshDatabase::class);

it('menolak penjual membeli produk miliknya sendiri', function () {
    $seller = User::factory()->create(['role' => 'petani', 'address' => 'Jl. Tani 1']);
    $product = Product::create([
        'user_id' => $seller->id,
        'name' => 'Traktor Tangan',
        'category' => 'alat_pertanian',
        'price' => 10000000,
        'stock' => 2,
        'unit' => 'unit',
    ]);

    Sanctum::actingAs($seller, ['orders:create']);

    $this->postJson('/api/cart', ['product_id' => $product->id, 'quantity' => 1])
        ->assertStatus(422)
        ->assertJsonValidationErrors(['product_id']);

    $this->postJson('/api/orders', [
        'product_id' => $product->id,
        'quantity' => 1,
        'shipping_address' => 'Jl. Tani 1',
    ])->assertStatus(422)
        ->assertJsonValidationErrors(['product_id']);
});

it('menyimpan snapshot harga dan nama produk serta mengembalikan stok saat dibatalkan', function () {
    $seller = User::factory()->create(['role' => 'petani']);
    $buyer = User::factory()->create(['role' => 'pembeli', 'address' => 'Jl. Pembeli 2']);

    $product = Product::create([
        'user_id' => $seller->id,
        'name' => 'Beras Organik',
        'category' => 'hasil_pertanian',
        'price' => 20000,
        'stock' => 10,
        'unit' => 'kg',
    ]);

    Sanctum::actingAs($buyer, ['orders:create', 'orders:read']);
    $orderId = $this->postJson('/api/orders', [
        'product_id' => $product->id,
        'quantity' => 3,
        'shipping_address' => 'Jl. Pembeli 2',
    ])->assertCreated()
        ->assertJsonPath('data.product_name', 'Beras Organik')
        ->assertJsonPath('data.unit_price', 20000)
        ->json('data.id');

    expect($product->fresh()->stock)->toBe(7);

    // Harga produk diubah penjual, snapshot di order tetap 20000
    $product->update(['price' => 25000]);

    $this->postJson("/api/orders/{$orderId}/cancel")
        ->assertOk()
        ->assertJsonPath('data.status', 'cancelled')
        ->assertJsonPath('data.unit_price', 20000);

    expect($product->fresh()->stock)->toBe(10);
});

it('mengizinkan penjual mengisi resi saat shipped dan pembeli menyelesaikan pesanan', function () {
    $seller = User::factory()->create(['role' => 'petani']);
    $buyer = User::factory()->create(['role' => 'pembeli']);
    $product = Product::create([
        'user_id' => $seller->id,
        'name' => 'Sprayer Elektrik',
        'category' => 'alat_pertanian',
        'price' => 500000,
        'stock' => 5,
        'unit' => 'unit',
    ]);

    Sanctum::actingAs($buyer, ['orders:create', 'orders:read']);
    $orderId = $this->postJson('/api/orders', [
        'product_id' => $product->id,
        'quantity' => 1,
        'shipping_address' => 'Jl. Kebun 3',
    ])->json('data.id');

    Sanctum::actingAs($seller, ['orders:update']);
    $this->patchJson("/api/orders/{$orderId}/status", [
        'status' => 'shipped',
        'courier' => 'JNE Cargo',
        'tracking_number' => 'TN-998877',
    ])->assertOk()
        ->assertJsonPath('data.courier', 'JNE Cargo')
        ->assertJsonPath('data.tracking_number', 'TN-998877');

    Sanctum::actingAs($buyer, ['orders:read']);
    $this->postJson("/api/orders/{$orderId}/complete")
        ->assertOk()
        ->assertJsonPath('data.status', 'completed');

    $this->assertDatabaseHas('ledger_entries', [
        'order_id' => $orderId,
        'seller_id' => $seller->id,
        'gross_amount' => 500000,
        'platform_fee' => 15000,
        'net_seller_amount' => 485000,
    ]);
});
