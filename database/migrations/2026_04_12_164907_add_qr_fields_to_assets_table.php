<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            if (!Schema::hasColumn('assets', 'qr_code_value')) {
                $table->string('qr_code_value')->nullable()->unique();
            }

            if (!Schema::hasColumn('assets', 'barcode_value')) {
                $table->string('barcode_value')->nullable()->unique();
            }
        });
    }

    public function down(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            if (Schema::hasColumn('assets', 'qr_code_value')) {
                $table->dropColumn('qr_code_value');
            }

            if (Schema::hasColumn('assets', 'barcode_value')) {
                $table->dropColumn('barcode_value');
            }
        });
    }
};