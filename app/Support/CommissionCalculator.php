<?php

namespace App\Support;

use App\Models\Product;
use InvalidArgumentException;

class CommissionCalculator
{
    public static function rateForCategory(?string $category): float
    {
        return match ($category) {
            Product::CATEGORY_ALAT => 0.03,   // 3% komisi alat pertanian
            Product::CATEGORY_HASIL => 0.02,  // 2% komisi hasil pertanian
            default => 0.025,
        };
    }

    /**
     * Hitung pembagian pendapatan kotor, biaya komisi platform, dan pendapatan bersih penjual.
     *
     * @return array{gross_amount: int, platform_fee: int, net_seller_amount: int, commission_rate: float}
     */
    public static function split(int $grossAmount, ?string $category = null): array
    {
        if ($grossAmount < 0) {
            throw new InvalidArgumentException('Nilai transaksi tidak boleh negatif.');
        }

        $rate = self::rateForCategory($category);
        $fee = (int) round($grossAmount * $rate);

        return [
            'gross_amount' => $grossAmount,
            'platform_fee' => $fee,
            'net_seller_amount' => $grossAmount - $fee,
            'commission_rate' => $rate,
        ];
    }
}
