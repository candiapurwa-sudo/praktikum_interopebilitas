<?php

use App\Support\OrderCalculator;

test('menghitung total harga pesanan dengan benar', function (int $unitPrice, int $quantity, int $expected) {
    expect(OrderCalculator::calculateTotal($unitPrice, $quantity))->toBe($expected);
})->with([
    'beras 5 kg' => [18500, 5, 92500],
    'traktor 2 unit' => [14500000, 2, 29000000],
    'cabai 1 kg' => [42000, 1, 42000],
]);

test('melempar exception jika harga negatif atau jumlah tidak valid', function (int $unitPrice, int $quantity) {
    expect(fn () => OrderCalculator::calculateTotal($unitPrice, $quantity))
        ->toThrow(InvalidArgumentException::class);
})->with([
    'harga negatif' => [-1000, 2],
    'jumlah nol' => [15000, 0],
    'jumlah negatif' => [15000, -3],
]);

test('memeriksa kecukupan stok produk', function (int $stock, int $qty, bool $expected) {
    expect(OrderCalculator::hasEnoughStock($stock, $qty))->toBe($expected);
})->with([
    'stok cukup' => [10, 4, true],
    'stok pas' => [5, 5, true],
    'stok kurang' => [3, 5, false],
    'jumlah nol' => [10, 0, false],
]);
