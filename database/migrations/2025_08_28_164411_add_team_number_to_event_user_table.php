<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Añade en actions:
 * - team_number: nº de equipo (1..num_teams) o NULL si no es por equipos
 */
return new class extends Migration {
    public function up(): void
    {
        Schema::table('actions', function (Blueprint $table) {
            $table->tinyInteger('team_number')->nullable()->after('event_id');
            $table->index(['event_id', 'team_number'], 'actions_event_team_idx');
        });
    }

    public function down(): void
    {
        Schema::table('actions', function (Blueprint $table) {
            $table->dropIndex('actions_event_team_idx');
            $table->dropColumn('team_number');
        });
    }
};
