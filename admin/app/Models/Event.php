<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'event_start_date_time',
        'event_end_date_time',
        'location_id',
        'description',
        'current_loc',
        'sent_at',
        'status',
        'age',
        'price',
        'where',
        'max_people',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function likedBy()
    {
        return $this->hasMany(Action::class, 'event_id')->where('is_like', 1);
    }

    public function disLikedBy()
    {
        return $this->hasMany(Action::class, 'event_id')->where('is_like', 0);
    }

    public function location()
    {
        return $this->belongsTo(City::class);
    }

    public function imgs()
    {
        return $this->hasMany(EventImg::class);
    }

    /** ← NUEVO */
    public function reports()
    {
        return $this->hasMany(Report::class);
    }
}
