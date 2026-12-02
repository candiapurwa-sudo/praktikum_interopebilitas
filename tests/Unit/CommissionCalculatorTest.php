<?php

use App\Support\CommissionCalculator;

test('menghitung split komisi platform dan pendapatan bersih penjual', function (int $gross, ?string $category, float $rate, int $fee, int $net) {
    $result = CommissionCalculator::split($gross, $category);

    expect($result)->toBe([
        'gross_amount' => $gross,
        'platform_fee' => $fee,
        'net_seller_amount' => $net,
        'commission_rate' => $rate,
    ]);
})->with([
    'alat pertanian 3%' => [1000000, 'alat_pertanian', 0.03, 30000, 970000],
    'hasil pertanian 2%' => [500000, 'hasil_pertanian', 0.02, 10000, 490000],
]);

test('melempar exception jika nilai transaksi negatif', function () {
    expect(fn () => CommissionCalculator::split(-5000, 'alat_pertanian'))
        ->toThrow(InvalidArgumentException::class);
});
