<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('actions', function (Blueprint $table) {
            // ✅ Creamos un índice compuesto para acelerar consultas por event_id, team_number, is_like, is_accept
            $table->index(
                ['event_id', 'team_number', 'is_like', 'is_accept'],
                'actions_event_team_like_accept_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::table('actions', function (Blueprint $table) {
            // ❌ Eliminamos el índice si se hace rollback
            $table->dropIndex('actions_event_team_like_accept_idx');
        });
    }
};
