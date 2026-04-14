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
        Schema::create('locations', function (Blueprint $table) {
            // explicit PK name per ERD
            $table->increments('location_id');

            // building, floor, room and optional description
            $table->string('building', 100)->nullable();
            $table->string('floor', 20)->nullable();
            $table->string('room_number', 50)->nullable();
            $table->string('description', 150)->nullable();

            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('locations');
    }
};
