<?php

use App\Support\ProductOwnership;

test('memeriksa otorisasi kepemilikan produk dan peran admin', function (int $userId, ?int $ownerId, ?string $role, bool $expected) {
    expect(ProductOwnership::allows($userId, $ownerId, $role))->toBe($expected);
})->with([
    'pemilik produk' => [7, 7, 'petani', true],
    'pengguna lain bukan admin' => [8, 7, 'petani', false],
    'pembeli bukan pemilik' => [8, 7, 'pembeli', false],
    'admin dapat mengelola semua produk' => [99, 7, 'admin', true],
    'tanpa owner untuk non-admin' => [7, null, 'petani', false],
]);
