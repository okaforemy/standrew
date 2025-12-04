<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Merch extends Model
{
    protected $fillable = [
        'cover_image',
        'title',
        'description',
        'price',
        'size',
        'color',
        'is_new',
        'features',
    ];

    protected $casts = [
        'is_new' => 'boolean',
        'price' => 'decimal:2',
    ];
}
