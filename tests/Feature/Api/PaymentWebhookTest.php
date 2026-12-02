<?php

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Laravel\Sanctum\Sanctum;

uses(LazilyRefreshDatabase::class);

it('membuat QRIS dinamis dan memproses webhook pembayaran secara idempoten', function () {
    $seller = User::factory()->create(['role' => 'petani']);
    $buyer = User::factory()->create(['role' => 'pembeli']);

    $product = Product::create([
        'user_id' => $seller->id,
        'name' => 'Jagung Pipil',
        'category' => 'hasil_pertanian',
        'price' => 10000,
        'stock' => 50,
        'unit' => 'kg',
    ]);

    Sanctum::actingAs($buyer, ['orders:create']);
    $orderId = $this->postJson('/api/orders', [
        'product_id' => $product->id,
        'quantity' => 10,
        'shipping_address' => 'Jl. Merdeka 10',
    ])->json('data.id');

    $qrisRes = $this->postJson('/api/payments/qris', ['order_id' => $orderId])
        ->assertCreated()
        ->assertJsonPath('data.status', 'pending');

    $ref = $qrisRes->json('data.reference_id');

    // Webhook pertama: memproses pembayaran & mencatat ledger
    $this->postJson('/api/webhooks/payment', [
        'reference_id' => $ref,
        'idempotency_key' => 'wh_key_001',
        'status' => 'paid',
    ])->assertOk()
        ->assertJsonPath('already_processed', false)
        ->assertJsonPath('data.status', 'paid')
        ->assertJsonPath('data.order.status', 'paid');

    // Webhook kedua dengan idempotency_key sama: tidak memproses ulang
    $this->postJson('/api/webhooks/payment', [
        'reference_id' => $ref,
        'idempotency_key' => 'wh_key_001',
        'status' => 'paid',
    ])->assertOk()
        ->assertJsonPath('already_processed', true);

    $this->assertDatabaseCount('ledger_entries', 1);
    $this->assertDatabaseHas('ledger_entries', [
        'order_id' => $orderId,
        'gross_amount' => 100000,
        'platform_fee' => 2000,
        'net_seller_amount' => 98000,
    ]);
});
