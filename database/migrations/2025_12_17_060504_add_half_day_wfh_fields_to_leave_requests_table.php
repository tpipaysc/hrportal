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
        Schema::table('leave_requests', function (Blueprint $table) {
            $table->enum('leave_type', ['full_day', 'half_day', 'work_from_home'])->default('full_day')->after('to_date');
            $table->enum('half_day_period', ['morning', 'afternoon'])->nullable()->after('leave_type');
            $table->string('work_location')->nullable()->after('half_day_period');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('leave_requests', function (Blueprint $table) {
            $table->dropColumn(['leave_type', 'half_day_period', 'work_location']);
        });
    }
};
