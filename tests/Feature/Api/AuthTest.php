<?php

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(LazilyRefreshDatabase::class);

it('dapat mendaftarkan akun petani atau pembeli baru', function () {
    $response = $this->postJson('/api/register', [
        'name' => 'Pak Hendra',
        'email' => 'hendra@tani.id',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'role' => 'petani',
    ]);

    $response->assertCreated()
        ->assertJsonPath('user.email', 'hendra@tani.id')
        ->assertJsonPath('user.role', 'petani');

    $this->assertDatabaseHas('users', [
        'email' => 'hendra@tani.id',
        'role' => 'petani',
    ]);
});

it('gagal registrasi jika validasi tidak terpenuhi', function () {
    $this->postJson('/api/register', [
        'name' => '',
        'email' => 'bukan-email',
        'password' => '123',
        'role' => 'superhero',
    ])->assertStatus(422)
        ->assertJsonValidationErrors(['name', 'email', 'password', 'role']);
});

it('dapat login dan memperoleh bearer token beserta abilities sesuai mode', function () {
    User::factory()->create([
        'email' => 'petani@tani.id',
        'password' => Hash::make('password123'),
        'role' => 'petani',
    ]);

    $response = $this->postJson('/api/login', [
        'email' => 'petani@tani.id',
        'password' => 'password123',
        'mode' => 'manage',
    ]);

    $response->assertOk()
        ->assertJsonPath('token_type', 'Bearer')
        ->assertJsonStructure(['token', 'abilities', 'user']);

    expect($response->json('abilities'))->toContain('products:create', 'products:read');
});

it('gagal login jika kredensial salah', function () {
    User::factory()->create([
        'email' => 'petani@tani.id',
        'password' => Hash::make('password123'),
    ]);

    $this->postJson('/api/login', [
        'email' => 'petani@tani.id',
        'password' => 'salah-password',
    ])->assertStatus(422)
        ->assertJsonValidationErrors(['email']);
});

it('menolak akses profile tanpa token dan mengizinkan setelah login', function () {
    $this->getJson('/api/profile')->assertUnauthorized();

    $user = User::factory()->create([
        'password' => Hash::make('password123'),
    ]);

    $token = $this->postJson('/api/login', [
        'email' => $user->email,
        'password' => 'password123',
    ])->json('token');

    $this->withToken($token)
        ->getJson('/api/profile')
        ->assertOk()
        ->assertJsonPath('user.email', $user->email);

    $this->withToken($token)
        ->postJson('/api/logout')
        ->assertOk();
});

it('mewajibkan autentikasi login untuk mengakses fitur pembeli, admin petani, dan super admin', function () {
    $this->postJson('/api/demo/switch-role', ['role' => 'admin'])->assertNotFound();
    $this->getJson('/api/admin/dashboard')->assertUnauthorized();
    $this->getJson('/api/seller/reports')->assertUnauthorized();
    $this->getJson('/api/cart')->assertUnauthorized();
});
