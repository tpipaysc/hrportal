<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    Schema::create('work_reports', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('user_id'); // employee
        $table->date('report_date');
        $table->text('tasks_done');
        $table->text('issues')->nullable();
        $table->text('next_plan')->nullable();
        $table->timestamps();

        $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
    });
}

public function down()
{
    Schema::dropIfExists('work_reports');
}


    /**
     * Reverse the migrations.
     */
    
};
