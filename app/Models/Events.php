<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Events extends Model
{
    protected $fillable = [
        'title',
        'description',
        'event_date',
        'event_time',
        'location',
        'cover_image',
    ];

    protected $casts = [
        'event_date' => 'date',
    ];
}
