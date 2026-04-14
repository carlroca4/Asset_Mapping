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
        Schema::create('maintenance', function (Blueprint $table) {
            // explicit PK per ERD
            $table->increments('maintenance_id');

            // reference to asset (assets.asset_id)
            $table->unsignedInteger('asset_id')->nullable();
            $table->foreign('asset_id')->references('asset_id')->on('assets')->cascadeOnDelete();

            // maintenance details
            $table->date('maintenance_date')->nullable();
            $table->enum('maintenance_type', ['Preventive','Corrective','Inspection','Calibration','Cleaning','Software Update','Others'])->nullable();
            $table->string('description', 255)->nullable();

            $table->enum('status', ['Scheduled','Completed','Overdue','Cancelled'])->default('Scheduled');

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
        Schema::dropIfExists('maintenance');
    }
};
