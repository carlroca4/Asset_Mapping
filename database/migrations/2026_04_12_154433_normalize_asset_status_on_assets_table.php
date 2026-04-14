<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        if (config('database.default') === 'sqlite') {
            DB::table('assets')->where('status', 'Newly Acquired')->update(['status' => 'newly_acquired']);
            DB::table('assets')->where('status', 'Active')->update(['status' => 'active']);
            DB::table('assets')->where('status', 'For Repair')->update(['status' => 'for_repair']);
            DB::table('assets')->where('status', 'For Disposal')->update(['status' => 'for_disposal']);
            DB::table('assets')->where('status', 'For Pull Out')->update(['status' => 'for_disposal']);
            return;
        }

        DB::statement("
            ALTER TABLE assets
            MODIFY status ENUM(
                'newly_acquired',
                'active',
                'for_repair',
                'under_repair',
                'for_disposal',
                'disposed'
            ) NOT NULL DEFAULT 'newly_acquired'
        ");

        DB::table('assets')->where('status', 'Newly Acquired')->update(['status' => 'newly_acquired']);
        DB::table('assets')->where('status', 'Active')->update(['status' => 'active']);
        DB::table('assets')->where('status', 'For Repair')->update(['status' => 'for_repair']);
        DB::table('assets')->where('status', 'For Disposal')->update(['status' => 'for_disposal']);
        DB::table('assets')->where('status', 'For Pull Out')->update(['status' => 'for_disposal']);
    }

    public function down(): void
    {
        //
    }
};