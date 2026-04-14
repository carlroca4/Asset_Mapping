<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assets', function (Blueprint $table) {
            $table->id();
            $table->string('asset_code')->unique();
            $table->string('qr_code_value')->nullable()->unique();
            $table->string('barcode_value')->nullable()->unique();
            $table->string('asset_name');
            $table->string('category');
            $table->date('acquisition_date');
            $table->decimal('acquisition_cost', 12, 2)->default(0);
            $table->enum('status', [
                'newly_acquired',
                'active',
                'for_repair',
                'for_disposal',
                'disposed'
            ])->default('newly_acquired');
            $table->string('qr_code_path')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};