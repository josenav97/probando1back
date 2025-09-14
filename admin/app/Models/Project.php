<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'seller_id',
        'project_name',
        'about_project',
        'project_price',
        'atteched_file',
        'full_amount',
        'milestone',
        'status',
        'is_delete',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_delete',0);
    }

    public function seller()
    {
        return $this->belongsTo(User::class,'seller_id');
    }
    public function buyer()
    {
        return $this->belongsTo(User::class,'user_id');
    }

    public function projectImgs()
    {
        return $this->hasMany(ProjectImg::class,'project_id');
    }
}
