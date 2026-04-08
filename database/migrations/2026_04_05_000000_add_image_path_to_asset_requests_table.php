<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (! Schema::hasColumn('asset_requests', 'image_path')) {
            Schema::table('asset_requests', function (Blueprint $table) {
                $table->string('image_path')->nullable()->after('description');
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasColumn('asset_requests', 'image_path')) {
            Schema::table('asset_requests', function (Blueprint $table) {
                $table->dropColumn('image_path');
            });
        }
    }
};
