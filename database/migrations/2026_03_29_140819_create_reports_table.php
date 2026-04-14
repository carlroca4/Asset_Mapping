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
        Schema::create('reports', function (Blueprint $table) {
            // Use explicit PK name to match ERD (Reports_ID)
            $table->increments('reports_id');

            // optional maintenance reference (add FK if you have a maintenance table)
            $table->unsignedInteger('maintenance_id')->nullable();

            // optional repair reference (repair_histories.repair_id is unsigned integer)
            $table->unsignedInteger('repair_id')->nullable();
            $table->foreign('repair_id')->references('repair_id')->on('repair_histories')->cascadeOnDelete();
            // optional repair reference

            // unit head (user) who filed / owns the report
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();

            $table->string('description', 150)->nullable();

            $table->enum('status', ['Repair','Transfer','Maintenance','Disposal'])->default('Repair');

            $table->text('notes')->nullable();

            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
