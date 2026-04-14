<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('repair_histories', function (Blueprint $table) {
            $table->foreignId('request_id')->nullable()->constrained('asset_requests')->nullOnDelete();
            $table->enum('result', ['successful', 'failed'])->nullable();
            $table->unsignedBigInteger('recorded_by')->nullable();
            $table->text('technician_notes')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('repair_histories', function (Blueprint $table) {
            $table->dropColumn(['request_id', 'result', 'recorded_by', 'technician_notes']);
        });
    }
};