<?php

use App\Models\LedgerEntry;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Laravel\Sanctum\Sanctum;

uses(LazilyRefreshDatabase::class);

it('menghasilkan laporan penjualan, ekspor CSV, dan alur penarikan dana penjual', function () {
    $seller = User::factory()->create(['role' => 'petani']);
    $buyer = User::factory()->create(['role' => 'pembeli']);
    $admin = User::factory()->create(['role' => 'admin']);

    $product = Product::create([
        'user_id' => $seller->id,
        'name' => 'Mesin Perontok Padi',
        'category' => 'alat_pertanian',
        'price' => 1000000,
        'stock' => 3,
        'unit' => 'unit',
    ]);

    $order = Order::create([
        'buyer_id' => $buyer->id,
        'product_id' => $product->id,
        'product_name' => 'Mesin Perontok Padi',
        'unit_price' => 1000000,
        'quantity' => 1,
        'total_price' => 1000000,
        'status' => 'paid',
        'shipping_address' => 'Jl. Sawah 1',
    ]);

    LedgerEntry::create([
        'order_id' => $order->id,
        'seller_id' => $seller->id,
        'gross_amount' => 1000000,
        'platform_fee' => 30000,
        'net_seller_amount' => 970000,
        'commission_rate' => 0.03,
    ]);

    Sanctum::actingAs($seller);

    $this->getJson('/api/seller/reports')
        ->assertOk()
        ->assertJsonPath('data.gross_amount', 1000000)
        ->assertJsonPath('data.platform_fee', 30000)
        ->assertJsonPath('data.available_balance', 970000);

    $this->get('/api/seller/reports/export')
        ->assertOk()
        ->assertHeader('content-type', 'text/csv; charset=UTF-8');

    // Tarik melebihi saldo ditolak 422
    $this->postJson('/api/withdrawals', [
        'amount' => 9999999,
        'bank_name' => 'BRI',
        'account_number' => '1234567890',
    ])->assertStatus(422);

    // Tarik sesuai saldo berhasil
    $wdId = $this->postJson('/api/withdrawals', [
        'amount' => 500000,
        'bank_name' => 'BRI',
        'account_number' => '1234567890',
    ])->assertCreated()
        ->json('data.id');

    // Penjual biasa tidak boleh approve withdrawal sendiri
    $this->patchJson("/api/withdrawals/{$wdId}", ['status' => 'approved'])
        ->assertForbidden();

    // Admin menyetujui withdrawal
    Sanctum::actingAs($admin);
    $this->patchJson("/api/withdrawals/{$wdId}", ['status' => 'approved'])
        ->assertOk()
        ->assertJsonPath('data.status', 'approved');
});
