<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Añade a events:
 * - is_team_event (bool)
 * - num_teams (2..4)
 * - team_size (personas por equipo)
 */
return new class extends Migration {
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->boolean('is_team_event')->default(false)->after('max_people');
            $table->tinyInteger('num_teams')->nullable()->after('is_team_event');
            $table->smallInteger('team_size')->nullable()->after('num_teams');
        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn(['is_team_event', 'num_teams', 'team_size']);
        });
    }
};
