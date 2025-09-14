<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB; // 👈 Necesario para teamOccupancy()

class Event extends Model
{
    use HasFactory;

    /**
     * ✅ Campos asignables en masa.
     * - Añadimos los de equipos: is_team_event, num_teams, team_size
     * - OJO: max_people solo es editable si NO es por equipos (si es por equipos lo recalcula el backend).
     */
    protected $fillable = [
        'user_id',
        'title',
        'event_start_date_time',
        'event_end_date_time',
        'location_id',
        'current_loc',
        'description',
        'sent_at',
        'age',
        'price',
        'max_people',   // editable solo cuando is_team_event = false
        'status',
        'where',
        // nuevos (modo equipos)
        'is_team_event',
        'num_teams',
        'team_size',
    ];

    /**
     * ✅ Casts: garantizan tipos correctos al leer/escribir.
     */
    protected $casts = [
        'is_team_event' => 'boolean',
        'num_teams'     => 'integer',
        'team_size'     => 'integer',
        'max_people'    => 'integer',
        'price'         => 'string',
        'age'           => 'string',
        'status'        => 'integer',
    ];

    // ─────────────────────────────────────────────────────────
    // Relaciones
    // ─────────────────────────────────────────────────────────

    /** 👤 Creador del evento */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /** 🚗 Carpools activos del evento */
    public function carpools()
    {
        return $this->hasMany(Carpool::class)->where('active', 1);
    }

    /** 🖼️ Imágenes del evento */
    public function imgs()
    {
        return $this->hasMany(EventImg::class);
    }

    /**
     * 👥 Participantes (many-to-many vía tabla actions).
     * Importante incluir 'team_number' en el pivote para saber a qué equipo pertenece cada usuario.
     * Mantengo 'is_like' e 'is_accept' como en tu app actual.
     */
    public function users()
    {
        return $this->belongsToMany(User::class, 'actions', 'event_id', 'user_id')
            ->withPivot(['is_accept', 'is_like', 'team_number'])
            ->withTimestamps();
    }

    /** 🏙️ Ciudad del evento */
    public function city()
    {
        return $this->belongsTo(City::class, 'location_id', 'id');
    }

    /** 👍 Acciones "like" (métrica) */
    public function likedBy()
    {
        return $this->hasMany(Action::class, 'event_id')->where('is_like', 1);
    }

    /** 📜 Acceso directo a acciones del evento (alias históricas) */
    public function action()
    {
        return $this->hasMany(Action::class, 'event_id');
    }

    public function actions()
    {
        return $this->hasMany(Action::class, 'event_id', 'id');
    }

    // ─────────────────────────────────────────────────────────
    // Helpers de capacidad / equipos
    // ─────────────────────────────────────────────────────────

    /**
     * 👥 Aforo total aplicable:
     * - Si es por equipos: num_teams * team_size
     * - Si no: max_people
     */
    public function computeMaxPeople(): int
    {
        if ($this->is_team_event && $this->num_teams && $this->team_size) {
            return (int) ($this->num_teams * $this->team_size);
        }
        return (int) ($this->max_people ?? 0);
    }
    public function approvedUsers()
{
    return $this->belongsToMany(User::class, 'actions', 'event_id', 'user_id')
        ->withPivot(['is_accept', 'is_like', 'team_number'])
        ->wherePivot('is_like', 1)
        ->wherePivot('is_accept', 1)
        ->withTimestamps();
}

    /**
     * ✅ Total de aceptados actual.
     * Ajusta la condición a tu regla real de “dentro” (aquí uso is_like = 1).
     */
    public function acceptedCount(): int
{
    return (int) $this->users()
        ->wherePivot('is_like', 1)
        ->wherePivot('is_accept', 1)
        ->count();
}

    /**
     * 📊 Ocupación por equipo → [team_number => count].
     * Se cuentan solo los que “cuentan dentro” (aquí is_like = 1).
     * No usamos alias del pivot; consultamos la tabla actions directamente para evitar problemas.
     */
    public function teamOccupancy(): array
    {
        if (!$this->is_team_event) return [];

        return DB::table('actions')
            ->select('team_number', DB::raw('COUNT(*) as total'))
            ->where('event_id', $this->id)
            ->where('is_like', 1)
            ->where('is_accept', 1)            // ⇄ cambia a is_accept = 1 si es tu regla
            ->whereNotNull('team_number')
            ->groupBy('team_number')
            ->pluck('total', 'team_number')
            ->toArray(); // p.ej. [1 => 4, 2 => 5, 3 => 2]
    }

    /**
     * 🟢 ¿Queda hueco total en el evento?
     */
    public function hasGlobalCapacity(): bool
    {
        return $this->acceptedCount() < $this->computeMaxPeople();
    }

    /**
     * 🟡 ¿Queda hueco en un equipo concreto?
     */
    public function hasTeamCapacity(int $teamNumber): bool
    {
        if (!$this->is_team_event) return true;
        if ($teamNumber < 1 || $teamNumber > (int) $this->num_teams) return false;

        $byTeam = $this->teamOccupancy();
        $used   = (int) ($byTeam[$teamNumber] ?? 0);
        return $used < (int) $this->team_size;
    }
}
