<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $fillable = [
        'event_id','reporter_id','reason','details','status'
    ];

    /* relaciones */
    public function event()    { return 
$this->belongsTo(Event::class); }
    public function reporter() { return 
$this->belongsTo(User::class,'reporter_id'); }
    public function reason()   { return 
$this->belongsTo(ReportReason::class,'reason','name'); }
}

