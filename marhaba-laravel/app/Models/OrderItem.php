<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'product_id',
        'item_name',
        'size_mode',
        'dimension_label',
        'width_m',
        'length_m',
        'area_sqm',
        'qty',
        'unit_price',
        'addons_json',
        'addons_amount',
        'line_total',
    ];

    protected $casts = [
        'width_m' => 'float',
        'length_m' => 'float',
        'area_sqm' => 'float',
        'qty' => 'integer',
        'unit_price' => 'integer',
        'addons_json' => 'array',
        'addons_amount' => 'integer',
        'line_total' => 'integer',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
