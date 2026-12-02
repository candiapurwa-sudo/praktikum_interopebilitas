<?php

namespace App\Support;

class LogisticsCalculator
{
    /**
     * Hitung estimasi ongkos kirim adaptif (Kargo Truk untuk alat berat vs Reguler/Instan untuk hasil panen/saprotan).
     *
     * @return array{service: string, shipping_cost: int, insurance_cost: int, eta: string}
     */
    public static function estimate(string $shippingType, int $totalWeightKg, int $subtotal, string $destinationProvince = 'Jawa Barat', string $mode = 'standard'): array
    {
        $weight = max(1, $totalWeightKg);
        $provinceFactor = str_contains(strtolower($destinationProvince), 'jawa') ? 1.0 : 1.45;

        if ($shippingType === 'kargo_truk') {
            $base = 120000 + ($weight * 2500);
            $shipping = (int) round($base * $provinceFactor);
            $insurance = (int) round($subtotal * 0.005);

            return [
                'service' => 'Ekspedisi Kargo Truk Tani',
                'shipping_cost' => $shipping,
                'insurance_cost' => $insurance,
                'eta' => '2-4 hari kerja',
            ];
        }

        $isInstant = $mode === 'instant';
        $ratePerKg = $isInstant ? 6000 : 3000;
        $base = ($isInstant ? 25000 : 12000) + ($weight * $ratePerKg);
        $shipping = (int) round($base * $provinceFactor);

        return [
            'service' => $isInstant ? 'Kurir Instan / Same-Day Segar' : 'Kurir Reguler Tani',
            'shipping_cost' => $shipping,
            'insurance_cost' => (int) round($subtotal * 0.002),
            'eta' => $isInstant ? 'Hari ini (3-6 jam)' : '1-2 hari kerja',
        ];
    }
}
