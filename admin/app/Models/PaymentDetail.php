<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'payment_id',
        'reference_id',
        'email',
        'phone',
        'transaction_amount',
        'payment_mode',
        'tax',
        'project_id',
        'milestone_id',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class,'project_id');
    }
    
    public function milestone()
    {
        return $this->belongsTo(Milestone::class,'milestone_id');
    }

}
