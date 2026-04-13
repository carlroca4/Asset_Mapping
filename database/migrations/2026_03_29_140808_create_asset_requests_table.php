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
            $table->increments('request_id');
            $table->unsignedInteger('create_asset_id');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->text('sap_pr_description')->nullable();
            $table->enum('nature_of_request', ['Item','Service'])->nullable();
            $table->enum('item_type', ['New item','Exist_item','Seasonal/One Off'])->nullable();
            $table->enum('type_of_request', ['CAPEX','Project Expenditure','Inventory Item','Others','ORG Supplies'])->nullable();
            $table->text('purpose')->nullable();
            $table->text('special_instruction')->nullable();
            $table->date('date_requested')->nullable();
            $table->date('date_needed')->nullable();
            $table->string('pr_number', 50)->nullable();
            $table->enum('status', ['approve','reject'])->default('approve');
            $table->unsignedBigInteger('academic_director_approved_by')->nullable();
            $table->unsignedBigInteger('executive_assistant_approved_by')->nullable();
            $table->unsignedBigInteger('final_admin_approved_by')->nullable();
            $table->timestamp('academic_director_approved_at')->nullable();
            $table->timestamp('executive_assistant_approved_at')->nullable();
            $table->timestamp('final_admin_approved_at')->nullable();
            $table->text('notes')->nullable();
            $table->string('charge_to', 255)->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->nullable();

            $table->foreign('create_asset_id')->references('asset_id')->on('assets')->cascadeOnDelete();
            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
            $table->foreign('academic_director_approved_by')->references('id')->on('users')->nullOnDelete();
            $table->foreign('executive_assistant_approved_by')->references('id')->on('users')->nullOnDelete();
            $table->foreign('final_admin_approved_by')->references('id')->on('users')->nullOnDelete();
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