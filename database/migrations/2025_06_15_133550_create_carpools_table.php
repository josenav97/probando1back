<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCarpoolsTable extends Migration
{
    public function up()
    {
        Schema::create('carpools', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->onDelete('cascade');
            $table->foreignId('driver_id')->constrained('users')->onDelete('cascade');
            $table->unsignedInteger('seats');
            $table->string('default_pickup');
            $table->dateTime('departure_time');
            $table->decimal('base_price', 6, 2)->default(0);
            $table->string('brand');
            $table->string('color');
            $table->string('license_plate')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('carpools');
    }
}
