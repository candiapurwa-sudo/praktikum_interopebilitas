<?php

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Laravel\Sanctum\Sanctum;

uses(LazilyRefreshDatabase::class);

it('dapat menambah, mengubah, menghapus item keranjang dan melakukan checkout atomik', function () {
    $seller = User::factory()->create(['role' => 'petani']);
    $buyer = User::factory()->create([
        'role' => 'pembeli',
        'phone' => '081311112222',
        'address' => 'Jl. Mawar No. 5, Bandung',
    ]);

    $p1 = Product::create([
        'user_id' => $seller->id,
        'name' => 'Beras Pandan Wangi',
        'category' => 'hasil_pertanian',
        'subcategory' => 'padi_beras',
        'price' => 20000,
        'stock' => 10,
        'unit' => 'kg',
    ]);

    $p2 = Product::create([
        'user_id' => $seller->id,
        'name' => 'Sprayer Elektrik',
        'category' => 'alat_pertanian',
        'subcategory' => 'sprayer',
        'price' => 500000,
        'stock' => 3,
        'unit' => 'unit',
    ]);

    Sanctum::actingAs($buyer, ['products:read', 'orders:read', 'orders:create']);

    $this->postJson('/api/cart', ['product_id' => $p1->id, 'quantity' => 2])->assertCreated();
    $this->postJson('/api/cart', ['product_id' => $p2->id, 'quantity' => 1])->assertCreated();

    $cartRes = $this->getJson('/api/cart')->assertOk();
    expect($cartRes->json('total_items'))->toBe(3);
    expect($cartRes->json('grand_total'))->toBe(540000);

    $checkoutRes = $this->postJson('/api/cart/checkout', [
        'shipping_address' => 'Jl. Mawar No. 5, Bandung',
        'recipient_phone' => '081311112222',
        'payment_method' => 'ewallet',
    ]);

    $checkoutRes->assertCreated()->assertJsonCount(2, 'data');

    expect($p1->fresh()->stock)->toBe(8);
    expect($p2->fresh()->stock)->toBe(2);
    expect($this->getJson('/api/cart')->json('total_items'))->toBe(0);
});

it('menolak checkout jika keranjang kosong', function () {
    $buyer = User::factory()->create(['role' => 'pembeli']);
    Sanctum::actingAs($buyer, ['orders:create']);

    $this->postJson('/api/cart/checkout', [
        'shipping_address' => 'Jl. Mawar No. 5, Bandung',
    ])->assertStatus(422)
        ->assertJsonValidationErrors(['cart']);
});
