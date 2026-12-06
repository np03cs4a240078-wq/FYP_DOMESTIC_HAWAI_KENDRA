<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('flights', function (Blueprint $table) {
            $table->id();
            $table->string('airline');
            $table->string('flight_number');
            $table->string('origin', 3);
            $table->string('destination', 3);
            $table->string('departure_time', 5);
            $table->string('arrival_time', 5);
            $table->unsignedInteger('distance_km');
            $table->unsignedInteger('base_fare_npr');
            $table->unsignedInteger('seats_available');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('flights');
    }
};
