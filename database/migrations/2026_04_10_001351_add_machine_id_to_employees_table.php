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
    Schema::table('employees', function (Blueprint $table) {
        // Only add machine_id if it's missing
        if (!Schema::hasColumn('employees', 'machine_id')) {
            $table->integer('machine_id')->nullable()->after('id');
        }

        // Only add employee_code if it's missing
        if (!Schema::hasColumn('employees', 'employee_code')) {
            $table->string('employee_code')->nullable()->after('machine_id');
        }
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn(['machine_id', 'employee_code']);
        });
    }
};