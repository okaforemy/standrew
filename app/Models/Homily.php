<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Homily extends Model
{
    protected $fillable = [
        'cover_image',
        'title',
        'content',
        'season',
        'date',
        'reading',
        'preacher',
    ];

    protected $casts = [
        'date' => 'date',
    ];
}
