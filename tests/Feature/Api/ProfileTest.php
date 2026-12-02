<?php

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Laravel\Sanctum\Sanctum;

uses(LazilyRefreshDatabase::class);

it('dapat memperbarui profil nama, nomor telepon, alamat, dan foto avatar', function () {
    $user = User::factory()->create(['role' => 'petani']);
    Sanctum::actingAs($user);

    $response = $this->post('/api/profile', [
        'name' => 'Pak Budi Santoso',
        'phone' => '081299988877',
        'address' => 'Jl. Tani Makmur No. 88, Subang',
        'avatar' => UploadedFile::fake()->image('profil.jpg', 200, 200),
    ], ['Accept' => 'application/json']);

    $response->assertOk()
        ->assertJsonPath('user.name', 'Pak Budi Santoso')
        ->assertJsonPath('user.phone', '081299988877')
        ->assertJsonPath('user.address', 'Jl. Tani Makmur No. 88, Subang');

    $avatarPath = $response->json('user.avatar');
    expect($avatarPath)->toStartWith('/uploads/avatars/');
    expect(file_exists(public_path(ltrim($avatarPath, '/'))))->toBeTrue();

    @unlink(public_path(ltrim($avatarPath, '/')));
});
