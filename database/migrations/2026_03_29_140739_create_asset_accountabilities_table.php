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
        Schema::create('asset_accountabilities', function (Blueprint $table) {
            // keep existing primary key `id` to avoid breaking existing code
            $table->id();

            // assets primary key is `asset_id` (int), reference it explicitly
            $table->unsignedInteger('asset_id');
            $table->foreign('asset_id')->references('asset_id')->on('assets')->cascadeOnDelete();

            // user who is accountable (unit head). Keep existing `user` column
            $table->unsignedBigInteger('user')->nullable();
            $table->foreign('user')->references('id')->on('users')->cascadeOnDelete();

            // when the assignment happened
            $table->dateTime('assign_date');

            // whether this is the current accountability row
            $table->tinyInteger('is_current')->default(1);

            // optional transfer reason and freeform notes per ERD
            $table->string('transfer_reason', 100)->nullable();
            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asset_accountabilities');
    }
};
