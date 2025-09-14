<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCarpoolPassengersTable extends Migration
{
    public function up()
    {
        Schema::create('carpool_passengers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('carpool_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('pickup_location')->nullable();
            $table->dateTime('pickup_time')->nullable();
            $table->decimal('price', 6, 2)->nullable();
            $table->boolean('is_public')->default(false);
            $table->enum('status', ['pending', 'accepted', 'rejected'])->default('pending');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('carpool_passengers');
    }
}
