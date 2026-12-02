<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'discount_type',
        'discount_value',
        'min_purchase',
        'max_discount',
        'expires_at',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'discount_value' => 'integer',
            'min_purchase' => 'integer',
            'max_discount' => 'integer',
            'expires_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function calculateDiscount(int $subtotal): int
    {
        if (! $this->is_active || ($this->expires_at && $this->expires_at->isPast())) {
            return 0;
        }

        if ($subtotal < $this->min_purchase) {
            return 0;
        }

        $discount = $this->discount_type === 'percent'
            ? (int) round($subtotal * ($this->discount_value / 100))
            : $this->discount_value;

        if ($this->max_discount !== null) {
            $discount = min($discount, $this->max_discount);
        }

        return min($discount, $subtotal);
    }
}
