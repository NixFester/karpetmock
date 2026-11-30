<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'slug',
        'sku',
        'name',
        'badge',
        'image_path',
        'unit_type',
        'price_retail',
        'price_reseller',
        'min_reseller_qty',
        'thickness',
        'material',
        'origin',
        'stock_status',
        'description',
        'standard_sizes_json',
        'advisor_tags_json',
        'is_featured',
        'sort_order',
    ];

    protected $casts = [
        'price_retail' => 'integer',
        'price_reseller' => 'integer',
        'min_reseller_qty' => 'integer',
        'standard_sizes_json' => 'array',
        'advisor_tags_json' => 'array',
        'is_featured' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function activePrice(string $buyerType = 'retail'): int
    {
        return $buyerType === 'reseller' ? $this->price_reseller : $this->price_retail;
    }

    public function unitLabel(): string
    {
        return $this->unit_type === 'pcs' ? 'pcs' : 'm²';
    }

    public static function formatRupiah(int|float $amount): string
    {
        return 'Rp '.number_format((float) $amount, 0, ',', '.');
    }
}
