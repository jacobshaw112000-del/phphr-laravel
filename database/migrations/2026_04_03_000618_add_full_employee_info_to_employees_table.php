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
        if (!Schema::hasColumn('employees', 'employee_code')) {
            $table->string('employee_code')->unique();
        }
        if (!Schema::hasColumn('employees', 'guardian_name')) {
            $table->string('guardian_name')->nullable();
        }
        if (!Schema::hasColumn('employees', 'guardian_profession')) {
            $table->string('guardian_profession')->nullable();
        }
        if (!Schema::hasColumn('employees', 'emergency_contact')) {
            $table->string('emergency_contact')->nullable();
        }
        if (!Schema::hasColumn('employees', 'address')) {
            $table->string('address')->nullable();
        }
        if (!Schema::hasColumn('employees', 'cnic')) {
            $table->string('cnic')->nullable();
        }
        if (!Schema::hasColumn('employees', 'position')) {
            $table->string('position')->nullable();
        }
        if (!Schema::hasColumn('employees', 'department')) {
            $table->string('department')->nullable();
        }
        if (!Schema::hasColumn('employees', 'date_joined')) {
            $table->date('date_joined')->nullable();
        }
        if (!Schema::hasColumn('employees', 'salary')) {
            $table->decimal('salary', 15, 2)->nullable();
        }
        if (!Schema::hasColumn('employees', 'marital_status')) {
            $table->string('marital_status')->nullable();
        }
        if (!Schema::hasColumn('employees', 'religion')) {
            $table->string('religion')->nullable();
        }
        if (!Schema::hasColumn('employees', 'bank_account')) {
            $table->string('bank_account')->nullable();
        }
        if (!Schema::hasColumn('employees', 'referred_by')) {
            $table->string('referred_by')->nullable();
        }
        if (!Schema::hasColumn('employees', 'photo')) {
            $table->string('photo')->nullable();
        }
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
{
    Schema::table('employees', function (Blueprint $table) {
        $columns = [
            'employee_code', 'guardian_name', 'guardian_profession', 'emergency_contact',
            'address', 'cnic', 'position', 'department', 'date_joined', 'salary',
            'marital_status', 'religion', 'bank_account', 'referred_by', 'photo'
        ];
        foreach ($columns as $column) {
            if (Schema::hasColumn('employees', $column)) {
                $table->dropColumn($column);
            }
        }
    });
}
};
