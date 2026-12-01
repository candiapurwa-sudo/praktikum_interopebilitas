<?php

namespace App\Support;

use InvalidArgumentException;

class OrderCalculator
{
    public static function calculateTotal(int $unitPrice, int $quantity): int
    {
        if ($unitPrice < 0) {
            throw new InvalidArgumentException('Harga satuan tidak boleh negatif.');
        }

        if ($quantity <= 0) {
            throw new InvalidArgumentException('Jumlah pembelian minimal 1.');
        }

        return $unitPrice * $quantity;
    }

    public static function hasEnoughStock(int $availableStock, int $requestedQuantity): bool
    {
        return $requestedQuantity > 0 && $availableStock >= $requestedQuantity;
    }
}
