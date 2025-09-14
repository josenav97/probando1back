<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEventAiProposalsTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('event_ai_proposals', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();

            // Relación con ciudades
            $table->foreignId('location_id')->constrained('cities')->onDelete('cascade');

            $table->dateTime('event_start_date_time');
            $table->dateTime('event_end_date_time');
            $table->integer('age')->default(18);
            $table->decimal('price', 8, 2)->default(0);
            $table->string('where')->nullable();
            $table->integer('max_people')->default(10);
            $table->text('images_json')->nullable(); // Guarda imágenes en formato JSON
            $table->enum('status', ['pending', 'accepted'])->default('pending');

            $table->timestamps(); // created_at y updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::dropIfExists('event_ai_proposals');
    }
}
