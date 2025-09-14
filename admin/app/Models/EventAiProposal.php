<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\EventAiProposal;
use App\Models\City;

class EventAiProposal extends Model
{
    use HasFactory;

    protected $table = 'event_ai_proposals';

    protected $fillable = [
        'title',
        'description',
        'location_id',
        'event_start_date_time',
        'event_end_date_time',
        'age',
        'price',
        'where',
        'max_people',
        'images_json',
        'status',
    ];

    /**
     * Relación con la ciudad (opcional)
     */
    public function location()
    {
        return $this->belongsTo(City::class, 'location_id');
    }

    /**
     * Accesor para obtener imágenes como array
     */
   public function getImagesAttribute()
{
    return $this->images_json ? json_decode($this->images_json, true) : [];
}

public function setImagesAttribute($value)
{
    $this->attributes['images_json'] = json_encode($value);
}
}
