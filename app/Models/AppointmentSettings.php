<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppointmentSettings extends Model
{
    protected $fillable = [
        'user_id',
        'available_month',
        'available_days',
        'start_time',
        'end_time',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
