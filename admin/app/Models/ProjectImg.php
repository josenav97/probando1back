<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectImg extends Model
{
    use HasFactory;

    protected $fillable = [
        'file_path',
        'user_id',
        'project_id',
    ];
}
