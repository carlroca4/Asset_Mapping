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
        Schema::create('asset_requests', function (Blueprint $table) {
        $table->id();
        $table->foreignId('asset_id')->constrained()->cascadeOnDelete();
        $table->foreignId('user')->constrained()->cascadeOnDelete();
        $table->enum('request_type', ['Repair','Transfer','Pull Out','Disposal']);
        $table->text('description')->nullable();
        $table->enum('status', ['Pending','Approved','Rejected','Completed']);
        $table->dateTime('request_date');
        $table->unsignedBigInteger('approved_by')->nullable();
        $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asset_requests');
    }
};
