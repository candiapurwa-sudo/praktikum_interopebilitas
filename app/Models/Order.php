<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    use HasFactory;

    public const STATUSES = [
        'pending',
        'paid',
        'shipped',
        'completed',
        'cancelled',
    ];

    protected $fillable = [
        'buyer_id',
        'product_id',
        'product_name',
        'unit_price',
        'variant_selected',
        'quantity',
        'total_price',
        'shipping_cost',
        'insurance_cost',
        'voucher_code',
        'discount_amount',
        'status',
        'escrow_status',
        'shipping_address',
        'recipient_phone',
        'payment_method',
        'courier',
        'tracking_number',
        'cancelled_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'unit_price' => 'integer',
            'quantity' => 'integer',
            'total_price' => 'integer',
            'cancelled_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function ledgerEntry()
    {
        return $this->hasOne(LedgerEntry::class);
    }

    public function review()
    {
        return $this->hasOne(Review::class);
    }

    public function dispute()
    {
        return $this->hasOne(Dispute::class);
    }

    public function buyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}
