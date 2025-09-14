<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Action extends Model
{
    use HasFactory;

    /**
     * Campos que se pueden asignar en masa.
     * Añadimos 'team_number' para guardar el nº de equipo (1..num_teams)
     * o NULL si el evento no es por equipos o no se eligió equipo.
     */
    protected $fillable = [
        'user_id',
        'event_id',
        'is_like',
        'is_accept',
        'sent_at',
        'team_number',   // 👈 NUEVO
    ];

    /**
     * Casts a tipos nativos para evitar sorpresas.
     */
    protected $casts = [
        'is_like'     => 'integer',
        'is_accept'   => 'integer',
        'team_number' => 'integer', // 👈 NUEVO
    ];

    /**
     * Relación con el evento.
     */
    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * Relación con el usuario.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * (Opcional) Scope útil si consideras "dentro" a quien tiene like/accept.
     * Ajusta a tu regla real (is_like == 1 o is_accept == 1).
     */
    public function scopeAccepted($query)
    {
        return $query->where('is_like', 1);
        // return $query->where('is_accept', 1); // <- usa este si tu lógica es por accept
    }
}
