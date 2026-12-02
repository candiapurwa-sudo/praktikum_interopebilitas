<?php

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Laravel\Sanctum\Sanctum;

uses(LazilyRefreshDatabase::class);

it('memperbarui status real-time ketika produk baru ditambahkan', function () {
    $petani = User::factory()->create(['role' => 'petani']);
    Sanctum::actingAs($petani, ['products:create']);

    $this->postJson('/api/products', [
        'name' => 'Cangkul Baja Anti Karat',
        'category' => 'alat_pertanian',
        'subcategory' => 'perkakas',
        'price' => 95000,
        'stock' => 15,
        'unit' => 'unit',
    ])->assertCreated();

    $this->getJson('/api/realtime/status')
        ->assertOk()
        ->assertJsonPath('realtime.type', 'product_created')
        ->assertJsonPath('realtime.message', 'Produk baru: Cangkul Baja Anti Karat');
});
