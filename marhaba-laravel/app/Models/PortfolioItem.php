<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortfolioItem extends Model
{
    protected $fillable = [
        'title',
        'category_label',
        'location',
        'image_path',
        'summary',
        'sort_order',
    ];

    protected $casts = [
        'sort_order' => 'integer',
    ];
}
