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
        Schema::create('user_reports', function (Blueprint 
$table) {
            $table->id();
            $table->unsignedBigInteger('event_id');
            $table->unsignedBigInteger('reported_user_id');
            $table->unsignedBigInteger('reported_by');
            $table->string('reason');
            $table->timestamps();

            
$table->foreign('event_id')->references('id')->on('events')->onDelete('cascade');
            
$table->foreign('reported_user_id')->references('id')->on('users')->onDelete('cascade');
            
$table->foreign('reported_by')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_reports');
    }
};

