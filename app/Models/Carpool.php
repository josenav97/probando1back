<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Carpool extends Model
{
    protected $fillable = [
        'event_id',
        'driver_id',
        'seats',
        'default_pickup',
        'departure_time',
        'base_price',
        'brand',
        'color',
        'license_plate',
        'notes',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function driver()
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    public function passengers()
    {
        return $this->hasMany(CarpoolPassenger::class);
    }
}
