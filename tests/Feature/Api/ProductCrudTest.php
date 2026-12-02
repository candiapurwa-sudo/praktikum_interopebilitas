<?php

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Laravel\Sanctum\Sanctum;

uses(LazilyRefreshDatabase::class);

it('menolak akses endpoint produk tanpa autentikasi', function () {
    $this->getJson('/api/products')->assertUnauthorized();
    $this->postJson('/api/products', [])->assertUnauthorized();
});

it('menolak pembuatan produk jika token tidak memiliki ability products:create', function () {
    $user = User::factory()->create(['role' => 'petani']);
    Sanctum::actingAs($user, ['products:read']);

    $this->postJson('/api/products', [
        'name' => 'Cangkul Baja',
        'category' => 'alat_pertanian',
        'price' => 85000,
        'stock' => 10,
        'unit' => 'unit',
    ])->assertForbidden();
});

it('membuat dan menyimpan produk alat pertanian maupun hasil pertanian', function () {
    $petani = User::factory()->create(['role' => 'petani']);
    Sanctum::actingAs($petani, ['products:create', 'products:read']);

    $payload = [
        'name' => 'Traktor Mini G1000',
        'category' => 'alat_pertanian',
        'description' => 'Traktor diesel siap pakai',
        'price' => 14500000,
        'stock' => 3,
        'unit' => 'unit',
        'condition' => 'baru',
        'location' => 'Subang',
    ];

    $response = $this->postJson('/api/products', $payload)
        ->assertCreated()
        ->assertJsonPath('data.name', 'Traktor Mini G1000')
        ->assertJsonPath('data.user_id', $petani->id);

    $this->assertDatabaseHas('products', [
        'id' => $response->json('data.id'),
        'category' => 'alat_pertanian',
        'user_id' => $petani->id,
    ]);
});

it('mengembalikan error validasi 422 untuk data produk yang tidak valid', function () {
    $petani = User::factory()->create(['role' => 'petani']);
    Sanctum::actingAs($petani, ['products:create']);

    $this->postJson('/api/products', [
        'name' => 'AB',
        'category' => 'elektronik',
        'price' => 10,
        'stock' => -5,
        'unit' => '',
    ])->assertStatus(422)
        ->assertJsonValidationErrors(['name', 'category', 'price', 'stock', 'unit']);
});

it('menampilkan dan memfilter daftar produk berdasarkan kategori', function () {
    $petani = User::factory()->create(['role' => 'petani']);
    Product::create([
        'user_id' => $petani->id,
        'name' => 'Sprayer Elektrik',
        'category' => 'alat_pertanian',
        'price' => 500000,
        'stock' => 5,
        'unit' => 'unit',
    ]);
    Product::create([
        'user_id' => $petani->id,
        'name' => 'Beras Pandan Wangi',
        'category' => 'hasil_pertanian',
        'price' => 18000,
        'stock' => 100,
        'unit' => 'kg',
    ]);

    Sanctum::actingAs($petani, ['products:read']);

    $this->getJson('/api/products?category=hasil_pertanian')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.name', 'Beras Pandan Wangi');
});

it('mengizinkan pemilik mengubah dan menghapus produk serta menolak pengguna lain', function () {
    $owner = User::factory()->create(['role' => 'petani']);
    $otherUser = User::factory()->create(['role' => 'petani']);
    $product = Product::create([
        'user_id' => $owner->id,
        'name' => 'Jagung Pipil',
        'category' => 'hasil_pertanian',
        'price' => 6500,
        'stock' => 200,
        'unit' => 'kg',
    ]);

    Sanctum::actingAs($otherUser, ['products:update', 'products:delete']);
    $this->putJson("/api/products/{$product->id}", ['price' => 7000])->assertForbidden();
    $this->deleteJson("/api/products/{$product->id}")->assertForbidden();

    Sanctum::actingAs($owner, ['products:update', 'products:delete']);
    $this->putJson("/api/products/{$product->id}", ['price' => 7000])
        ->assertOk()
        ->assertJsonPath('data.price', 7000);

    $this->deleteJson("/api/products/{$product->id}")->assertOk();
    $this->assertModelMissing($product);
});

it('mengizinkan admin mengelola produk milik pengguna lain', function () {
    $owner = User::factory()->create(['role' => 'petani']);
    $admin = User::factory()->create(['role' => 'admin']);
    $product = Product::create([
        'user_id' => $owner->id,
        'name' => 'Mesin Perontok Padi',
        'category' => 'alat_pertanian',
        'price' => 7200000,
        'stock' => 2,
        'unit' => 'unit',
    ]);

    Sanctum::actingAs($admin, ['products:update']);

    $this->putJson("/api/products/{$product->id}", ['stock' => 5])
        ->assertOk()
        ->assertJsonPath('data.stock', 5);
});

it('mendukung filter detail subkategori, kondisi, rentang harga, dan pengurutan', function () {
    $petani = User::factory()->create(['role' => 'petani']);
    Product::create([
        'user_id' => $petani->id,
        'name' => 'Traktor A',
        'category' => 'alat_pertanian',
        'subcategory' => 'traktor',
        'condition' => 'baru',
        'price' => 15000000,
        'stock' => 2,
        'unit' => 'unit',
    ]);
    Product::create([
        'user_id' => $petani->id,
        'name' => 'Traktor Bekas B',
        'category' => 'alat_pertanian',
        'subcategory' => 'traktor',
        'condition' => 'bekas',
        'price' => 8000000,
        'stock' => 1,
        'unit' => 'unit',
    ]);

    $this->getJson('/api/catalog?category=alat_pertanian&subcategory=traktor&condition=bekas&max_price=10000000')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.name', 'Traktor Bekas B');
});
