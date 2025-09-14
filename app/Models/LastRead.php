<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LastRead extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'event_id',
        'message_id',
        'read_at',
    ];
}
