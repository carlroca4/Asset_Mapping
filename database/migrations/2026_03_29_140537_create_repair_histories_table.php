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
        Schema::create('repair_histories', function (Blueprint $table) {
            // use explicit PK name per ERD
            $table->increments('repair_id');

            // reference asset (assets.asset_id)
            $table->unsignedInteger('asset_id');
            $table->foreign('asset_id')->references('asset_id')->on('assets')->cascadeOnDelete();

            $table->text('repair_description');
            $table->dateTime('repair_date');
            $table->decimal('repair_cost', 10, 2)->nullable();

            // status enum matching ERD
            $table->enum('status', ['Pending', 'In Progress', 'Completed', 'Cancelled'])->default('Pending');

            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('repair_histories');
    }
};
