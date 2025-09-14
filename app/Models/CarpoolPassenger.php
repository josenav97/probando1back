<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CarpoolPassenger extends Model
{
    protected $fillable = [
        'carpool_id',
        'user_id',
        'pickup_location',
        'pickup_time',
        'price',
        'is_public',
        'status',
        'notes',
    ];

    public function carpool()
    {
        return $this->belongsTo(Carpool::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
