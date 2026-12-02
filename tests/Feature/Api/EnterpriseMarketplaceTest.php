<?php

use App\Models\Product;
use App\Models\User;
use App\Models\Voucher;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;

uses(LazilyRefreshDatabase::class);

it('mendukung OTP lupa password, pengajuan KYC, dan verifikasi Super Admin', function () {
    $seller = User::factory()->create([
        'email' => 'mitra@tani.id',
        'password' => Hash::make('password123'),
        'role' => 'petani',
    ]);
    $admin = User::factory()->create(['role' => 'admin']);

    $otp = $this->postJson('/api/forgot-password', ['email' => 'mitra@tani.id'])
        ->assertOk()
        ->json('sandbox_otp');

    $this->postJson('/api/verify-otp', [
        'email' => 'mitra@tani.id',
        'otp_code' => $otp,
        'new_password' => 'newpass123',
    ])->assertOk();

    Sanctum::actingAs($seller);
    $this->postJson('/api/profile/kyc', [
        'store_name' => 'Agro Jaya',
        'kyc_document' => '3213012345678901',
    ])->assertOk()
        ->assertJsonPath('user.kyc_status', 'pending');

    Sanctum::actingAs($admin);
    $this->patchJson("/api/admin/kyc/{$seller->id}", ['status' => 'verified'])
        ->assertOk()
        ->assertJsonPath('data.store_verified', true);
});

it('menerapkan harga grosir bertingkat, voucher, logistik adaptif, dan dispute escrow', function () {
    $seller = User::factory()->create(['role' => 'petani']);
    $buyer = User::factory()->create(['role' => 'pembeli', 'address' => 'Jl. Merdeka 10']);
    $admin = User::factory()->create(['role' => 'admin']);

    $product = Product::create([
        'user_id' => $seller->id,
        'name' => 'Beras Organik',
        'category' => 'hasil_pertanian',
        'price' => 20000,
        'stock' => 100,
        'unit' => 'kg',
        'province' => 'Jawa Barat',
        'shipping_type' => 'reguler_instan',
        'weight_kg' => 1,
        'wholesale_tiers' => [['min_qty' => 10, 'price' => 17000]],
    ]);

    Voucher::create([
        'code' => 'PANEN10',
        'discount_type' => 'percent',
        'discount_value' => 10,
        'min_purchase' => 100000,
        'is_active' => true,
    ]);

    Sanctum::actingAs($buyer, ['orders:create', 'orders:read']);
    $itemId = $this->postJson('/api/cart', ['product_id' => $product->id, 'quantity' => 10])->json('data.id');

    $this->getJson('/api/cart')
        ->assertOk()
        ->assertJsonPath('data.0.unit_price', 17000)
        ->assertJsonPath('grand_total', 170000);

    $checkout = $this->postJson('/api/cart/checkout', [
        'cart_item_ids' => [$itemId],
        'voucher_code' => 'PANEN10',
        'destination_province' => 'Jawa Barat',
        'payment_method' => 'qris',
    ])->assertCreated();

    $orderId = $checkout->json('data.0.id');
    expect($checkout->json('data.0.discount_amount'))->toBe(17000);
    expect($checkout->json('data.0.escrow_status'))->toBe('held');

    // Simulasi kirim lalu komplain & refund oleh Admin
    Sanctum::actingAs($seller, ['orders:update']);
    $this->patchJson("/api/orders/{$orderId}/status", ['status' => 'shipped'])->assertOk();

    Sanctum::actingAs($buyer, ['orders:read']);
    $disputeId = $this->postJson("/api/orders/{$orderId}/dispute", [
        'reason' => 'Kemasan sobek',
        'description' => 'Karung beras sobek saat diterima di lokasi.',
    ])->assertCreated()
        ->json('data.id');

    Sanctum::actingAs($admin);
    $this->patchJson("/api/admin/disputes/{$disputeId}", [
        'status' => 'resolved_refund',
        'resolution_note' => 'Dana escrow dikembalikan penuh ke pembeli.',
    ])->assertOk()
        ->assertJsonPath('data.order.escrow_status', 'refunded');

    expect($product->fresh()->stock)->toBe(100);
});

it('mendukung live chat dengan penawaran RFQ yang dapat diterima penjual', function () {
    $seller = User::factory()->create(['role' => 'petani']);
    $buyer = User::factory()->create(['role' => 'pembeli']);
    $product = Product::create([
        'user_id' => $seller->id,
        'name' => 'Traktor Mini',
        'category' => 'alat_pertanian',
        'price' => 14500000,
        'stock' => 4,
        'unit' => 'unit',
    ]);

    Sanctum::actingAs($buyer);
    $msgId = $this->postJson('/api/chats', [
        'receiver_id' => $seller->id,
        'product_id' => $product->id,
        'message' => 'Nego 2 unit traktor pak',
        'offer_price' => 13500000,
        'offer_qty' => 2,
    ])->assertCreated()
        ->assertJsonPath('data.offer_status', 'pending')
        ->json('data.id');

    Sanctum::actingAs($seller);
    $this->patchJson("/api/chats/{$msgId}/offer", ['offer_status' => 'accepted'])
        ->assertOk()
        ->assertJsonPath('data.offer_status', 'accepted');
});
