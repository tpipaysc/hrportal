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
    Schema::table('users', function (Blueprint $table) {
    // Remove or comment this line if 'role' already exists
    // $table->string('role')->default('employee');

    if (!Schema::hasColumn('users', 'branch_id')) {
        $table->unsignedBigInteger('branch_id')->nullable()->after('role');
    }
});

}

public function down()
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn('branch_id');
    });
}

};
