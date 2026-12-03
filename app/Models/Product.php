<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    public const CATEGORY_ALAT = 'alat_pertanian';
    public const CATEGORY_HASIL = 'hasil_pertanian';

    public const CATEGORIES = [
        self::CATEGORY_ALAT,
        self::CATEGORY_HASIL,
    ];

    protected $fillable = [
        'sku',
        'user_id',
        'name',
        'category',
        'subcategory',
        'description',
        'price',
        'original_price',
        'stock',
        'unit',
        'condition',
        'location',
        'province',
        'shipping_type',
        'weight_kg',
        'variants',
        'wholesale_tiers',
        'media_gallery',
        'video_url',
        'is_flash_sale',
        'flash_sale_end',
        'moderation_status',
        'image',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'original_price' => 'integer',
            'stock' => 'integer',
            'weight_kg' => 'integer',
            'variants' => 'array',
            'wholesale_tiers' => 'array',
            'media_gallery' => 'array',
            'is_flash_sale' => 'boolean',
            'flash_sale_end' => 'datetime',
        ];
    }

    public function effectiveUnitPrice(int $quantity): int
    {
        $unitPrice = $this->price;
        if (! is_array($this->wholesale_tiers)) {
            return $unitPrice;
        }

        foreach ($this->wholesale_tiers as $tier) {
            $minQty = (int) ($tier['min_qty'] ?? 0);
            $tierPrice = (int) ($tier['price'] ?? 0);
            if ($minQty > 0 && $quantity >= $minQty && $tierPrice > 0 && $tierPrice < $unitPrice) {
                $unitPrice = $tierPrice;
            }
        }

        return $unitPrice;
    }

    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'product_id');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'product_id');
    }

    public function questions(): HasMany
    {
        return $this->hasMany(ProductQuestion::class, 'product_id');
    }
}
