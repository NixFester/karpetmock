<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InstagramPost extends Model
{
    protected $fillable = [
        'shortcode',
        'url',
        'typename',
        'caption',
        'image_path',
        'is_video',
        'likes',
        'posted_at',
    ];

    protected $casts = [
        'is_video' => 'boolean',
        'likes' => 'integer',
        'posted_at' => 'datetime',
    ];
}
