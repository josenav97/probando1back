<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $fillable = [
        'event_id',
        'sender_id',
        'receiver_id',
        'message_text',
        'sent_at',
        'is_group',
    ];

    public function sender()
    {
        return $this->belongsTo(User::class,'sender_id','id');
    }

    public function receiver()
    {
        return $this->belongsTo(User::class,'receiver_id','id');
    }

    public function file_path()
    {
        return $this->hasMany(MessageFile::class);
    }

}
