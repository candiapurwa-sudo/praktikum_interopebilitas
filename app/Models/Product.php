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
        'image',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'original_price' => 'integer',
            'stock' => 'integer',
        ];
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
