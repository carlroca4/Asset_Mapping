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
        Schema::create('asset_locations', function (Blueprint $table) {
            // explicit PK name per ERD
            $table->increments('asset_location_id');

            // reference asset (assets.asset_id)
            $table->unsignedInteger('asset_id');
            $table->foreign('asset_id')->references('asset_id')->on('assets')->cascadeOnDelete();

            // location reference (locations use `location_id` PK per ERD)
            $table->unsignedInteger('location_id');
            $table->foreign('location_id')->references('location_id')->on('locations')->cascadeOnDelete();

            // assignment timestamp
            $table->dateTime('assign_date');

            // preserve existing is_current flag if used elsewhere
            $table->boolean('is_current')->default(true);

            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asset_locations');
    }
};
