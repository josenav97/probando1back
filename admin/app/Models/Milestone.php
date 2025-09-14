<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Milestone extends Model
{
    use HasFactory;

    protected $fillable = [
        'milestone_title',
        'project_id',
        'amount',
        'start_date',
        'end_date',
        'status',
        'milestone_number',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class,'project_id');
    }
}
