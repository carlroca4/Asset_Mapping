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
        Schema::create('assets', function (Blueprint $table) {
            $table->increments('asset_id');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('asset_code', 50)->unique();
            $table->string('asset_name', 150);
            $table->enum('category', [
                'Furnitures and Fixtures',
                'General and Office Equipment',
                'Info and Equipment',
                'laboratory Apparatus and equipment',
                'library books',
                'Motor vehicles',
                'P.E Equipment',
                'Low value Asset'
            ])->nullable();
            $table->date('acquisition_date')->nullable();
            $table->decimal('acquisition_cost', 12, 2)->nullable();
            $table->enum('status', [
                'To Be Delivered',
                'Received',
                'Active',
                'Inactive',
                'Lost'
            ])->default('Active');
            $table->string('qr_code_path', 255)->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->nullable();

            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};
