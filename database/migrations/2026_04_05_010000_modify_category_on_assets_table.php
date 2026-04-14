<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */public function up(): void
{
    if (config('database.default') !== 'sqlite') {
        DB::statement("ALTER TABLE `assets` MODIFY `category` VARCHAR(255) NOT NULL");
    }
}

public function down(): void
{
    if (config('database.default') !== 'sqlite') {
        DB::statement("ALTER TABLE `assets` MODIFY `category` ENUM('IT Equipment','Furniture','Office Equipment','Fixture') NOT NULL");
    }
}
};
