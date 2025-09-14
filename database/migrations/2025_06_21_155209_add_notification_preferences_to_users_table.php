<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // 🔔 Preferencias de notificaciones del usuario
            $table->boolean('notif_joined_event')->default(1);   // Notif. cuando se une alguien a su plan
            $table->boolean('notif_chat_message')->default(1);   // Notif. de nuevos mensajes en el chat
            $table->boolean('notif_carpool')->default(1);        // Notif. relacionadas con el carpool
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'notif_joined_event',
                'notif_chat_message',
                'notif_carpool',
            ]);
        });
    }
};
