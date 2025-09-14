<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AcceptedUser extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'event_id',
        'user_id',
        'is_accept',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class,'event_id');
    }

    public function user()
    {
        return $this->belongsTo(Event::class,'user_id');
    }
}
