<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActiveGallary extends Model
{
    use HasFactory;
    protected $fillable = [
        'id',
        'image_path',
    ];
    
    public function getImageUrlAttribute()
    {
        if (!empty($this->attributes['image_path'])) {
            // Generate the full URL for the image
            return url($this->attributes['image_path']);
        }
        return null;
    }
}
