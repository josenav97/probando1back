<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;  // ← Asegúrate de importar DB

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Cambiamos 'age' de INT a VARCHAR(7)
        DB::statement("
            ALTER TABLE `events`
            MODIFY `age` VARCHAR(7) NOT NULL
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Volvemos 'age' a INT
        DB::statement("
            ALTER TABLE `events`
            MODIFY `age` INT NOT NULL
        ");
    }
};
