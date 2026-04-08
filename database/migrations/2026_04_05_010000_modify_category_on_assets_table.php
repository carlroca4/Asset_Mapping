<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Change `category` from ENUM to VARCHAR to accept arbitrary values
        // Use raw statement to avoid requiring doctrine/dbal
        DB::statement("ALTER TABLE `assets` MODIFY `category` VARCHAR(255) NOT NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert back to the original ENUM values. If unexpected values exist
        // this may fail — review before running `migrate:rollback`.
        DB::statement("ALTER TABLE `assets` MODIFY `category` ENUM('IT Equipment','Furniture','Office Equipment','Fixture') NOT NULL");
    }
};
