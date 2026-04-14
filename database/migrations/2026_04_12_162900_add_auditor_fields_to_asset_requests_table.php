<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('asset_requests', function (Blueprint $table) {
            $table->unsignedBigInteger('audited_by')->nullable()->after('approved_by');
            $table->timestamp('audited_at')->nullable()->after('audited_by');
        });
    }

    public function down(): void
    {
        Schema::table('asset_requests', function (Blueprint $table) {
            $table->dropColumn(['audited_by', 'audited_at']);
        });
    }
};