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
        Schema::create('holidays', function (Blueprint $table) {
            $table->id();
            $table->string('holiday_name')->comment('Name of the holiday');
            $table->date('holiday_date')->comment('Date of the holiday');
            $table->enum('holiday_type', ['national', 'religious', 'company', 'optional'])->default('national')->comment('Type of holiday');
            $table->text('description')->nullable()->comment('Description of the holiday');
            $table->boolean('is_recurring')->default(false)->comment('Whether the holiday repeats annually');
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null')->comment('User who created the holiday');
            $table->timestamps();
            
            $table->index(['holiday_date']);
            $table->index(['holiday_type']);
            $table->index(['is_recurring']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('holidays');
    }
};
