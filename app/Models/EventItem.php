<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventItem extends Model
{
    use HasFactory;

    protected $fillable = ['event_id', 'name', 'taken_by_user_id', 'created_by_user_id'];

    public function takenBy()
    {
        return $this->belongsTo(User::class, 'taken_by_user_id');
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}
