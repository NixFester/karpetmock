<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Addon extends Model
{
    protected $fillable = [
        'slug',
        'name',
        'pricing_type',
        'rate',
        'rate_label',
        'is_free_promo',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'rate' => 'integer',
        'is_free_promo' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];
}
