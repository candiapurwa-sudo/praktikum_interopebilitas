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

it('menggunakan alamat dan no telp dari profil saat checkout tanpa mengirim input manual', function () {
    $seller = User::factory()->create(['role' => 'petani']);
    $buyer = User::factory()->create([
        'role' => 'pembeli',
        'phone' => '081200001111',
        'address' => 'Jl. Kebun Jeruk No. 9, Bogor',
    ]);
    $product = Product::create([
        'user_id' => $seller->id,
        'name' => 'Jagung Pipil',
        'category' => 'hasil_pertanian',
        'price' => 7000,
        'stock' => 20,
        'unit' => 'kg',
    ]);

    Sanctum::actingAs($buyer, ['orders:create']);
    $itemId = $this->postJson('/api/cart', ['product_id' => $product->id, 'quantity' => 3])->json('data.id');

    $this->postJson('/api/cart/checkout', [
        'cart_item_ids' => [$itemId],
        'payment_method' => 'qris',
    ])->assertCreated()
        ->assertJsonPath('data.0.shipping_address', 'Jl. Kebun Jeruk No. 9, Bogor')
        ->assertJsonPath('data.0.recipient_phone', '081200001111')
        ->assertJsonPath('data.0.payment_method', 'qris');
});

it('hanya meng-checkout barang yang dipilih lewat checkbox dan menyisakan barang lain di keranjang', function () {
    $seller = User::factory()->create(['role' => 'petani']);
    $buyer = User::factory()->create(['role' => 'pembeli']);

    $p1 = Product::create([
        'user_id' => $seller->id,
        'name' => 'Beras Organik',
        'category' => 'hasil_pertanian',
        'price' => 18000,
        'stock' => 10,
        'unit' => 'kg',
    ]);
    $p2 = Product::create([
        'user_id' => $seller->id,
        'name' => 'Cangkul Baja',
        'category' => 'alat_pertanian',
        'price' => 90000,
        'stock' => 5,
        'unit' => 'unit',
    ]);

    Sanctum::actingAs($buyer, ['orders:create']);
    $item1 = $this->postJson('/api/cart', ['product_id' => $p1->id, 'quantity' => 2])->json('data.id');
    $this->postJson('/api/cart', ['product_id' => $p2->id, 'quantity' => 1])->assertCreated();

    $this->postJson('/api/cart/checkout', [
        'cart_item_ids' => [$item1],
        'shipping_address' => 'Jl. Kenanga No. 12, Garut',
        'payment_method' => 'cod',
    ])->assertCreated()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.unit_price', 18000)
        ->assertJsonPath('data.0.quantity', 2);

    expect($p1->fresh()->stock)->toBe(8);
    expect($p2->fresh()->stock)->toBe(5);
    expect($this->getJson('/api/cart')->json('total_items'))->toBe(1);
});
