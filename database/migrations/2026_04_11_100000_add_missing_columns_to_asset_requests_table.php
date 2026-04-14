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
        if (Schema::hasTable('asset_requests')) {
            Schema::table('asset_requests', function (Blueprint $table) {
                if (! Schema::hasColumn('asset_requests', 'create_asset_id')) {
                    $table->unsignedInteger('create_asset_id')->nullable()->after('request_id');
                }
                if (! Schema::hasColumn('asset_requests', 'image_path')) {
                    $table->string('image_path', 255)->nullable()->after('charge_to');
                }
                if (! Schema::hasColumn('asset_requests', 'updated_at')) {
                    $table->timestamp('updated_at')->nullable()->after('created_at');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('asset_requests')) {
            Schema::table('asset_requests', function (Blueprint $table) {
                if (Schema::hasColumn('asset_requests', 'create_asset_id')) {
                    $table->dropColumn('create_asset_id');
                }
                if (Schema::hasColumn('asset_requests', 'image_path')) {
                    $table->dropColumn('image_path');
                }
                if (Schema::hasColumn('asset_requests', 'updated_at')) {
                    $table->dropColumn('updated_at');
                }
            });
        }
    }
};
