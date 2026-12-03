<?php

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);

test('expired harvest product is hidden from public catalog but visible with include_expired', function () {
    $seller = User::factory()->create(['role' => 'petani']);

    $active = Product::create([
        'user_id' => $seller->id,
        'name' => 'Cabai Merah Segar',
        'category' => Product::CATEGORY_HASIL,
        'price' => 40000,
        'stock' => 20,
        'unit' => 'kg',
        'harvest_date' => now()->subDay(),
        'shelf_life_days' => 7,
        'expiry_date' => now()->addDays(6),
        'storage_condition' => 'suhu_ruang',
        'batch_code' => 'BATCH-CB-101',
    ]);

    $expired = Product::create([
        'user_id' => $seller->id,
        'name' => 'Cabai Merah Kedaluwarsa',
        'category' => Product::CATEGORY_HASIL,
        'price' => 35000,
        'stock' => 10,
        'unit' => 'kg',
        'harvest_date' => now()->subDays(10),
        'shelf_life_days' => 7,
        'expiry_date' => now()->subDays(3),
        'storage_condition' => 'suhu_ruang',
        'batch_code' => 'BATCH-CB-099',
    ]);

    $publicRes = $this->getJson('/api/catalog')->assertOk();
    $publicIds = collect($publicRes->json('data'))->pluck('id')->all();

    expect($publicIds)->toContain($active->id)
        ->not->toContain($expired->id);

    Sanctum::actingAs($seller, ['products:read']);
    $sellerRes = $this->getJson('/api/products?include_expired=1')->assertOk();
    $sellerIds = collect($sellerRes->json('data'))->pluck('id')->all();

    expect($sellerIds)->toContain($active->id, $expired->id);
});

test('seller can create harvest product with auto-computed expiry_date', function () {
    $seller = User::factory()->create(['role' => 'petani']);
    Sanctum::actingAs($seller, ['products:create', 'products:read']);

    $res = $this->postJson('/api/products', [
        'name' => 'Bawang Merah Brebes Baru',
        'category' => Product::CATEGORY_HASIL,
        'subcategory' => 'hortikultura',
        'price' => 32000,
        'stock' => 50,
        'unit' => 'kg',
        'harvest_date' => '2026-12-01 08:00:00',
        'shelf_life_days' => 10,
        'storage_condition' => 'cold_storage',
        'batch_code' => 'BATCH-BM-202',
    ])->assertCreated();

    expect($res->json('data.batch_code'))->toBe('BATCH-BM-202');
    expect($res->json('data.expiry_date'))->not->toBeNull();
});

test('super admin dashboard returns escrow_held_total and escrow_ledger', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    Sanctum::actingAs($admin, ['*']);

    $this->getJson('/api/admin/dashboard')
        ->assertOk()
        ->assertJsonStructure(['kyc_requests', 'disputes', 'withdrawals', 'escrow_held_total', 'escrow_ledger']);
});
