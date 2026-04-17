<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('employee_code')->unique()->nullable();
            $table->string('name');
            $table->string('guardian_name')->nullable();
            $table->string('guardian_profession')->nullable();
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->string('emergency_contact')->nullable();
            $table->string('address')->nullable();
            $table->string('cnic')->nullable();
            $table->string('position')->nullable();
            $table->string('department')->nullable();
            $table->date('date_joined')->nullable();
            $table->decimal('salary', 15, 2)->nullable();
            $table->string('marital_status')->nullable();
            $table->string('religion')->nullable();
            $table->string('bank_account')->nullable();
            $table->string('referred_by')->nullable();
            $table->string('photo')->nullable();
            $table->timestamps();
        });

        Schema::create('employee_educations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->onDelete('cascade');
            $table->string('institute')->nullable();
            $table->string('degree')->nullable();
            $table->string('duration')->nullable();
            $table->string('division')->nullable();
        });

        Schema::create('employee_experiences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->onDelete('cascade');
            $table->string('company')->nullable();
            $table->string('position')->nullable();
            $table->string('duration')->nullable();
            $table->text('responsibilities')->nullable();
        });
    }

    public function down(): void {
        Schema::dropIfExists('employee_experiences');
        Schema::dropIfExists('employee_educations');
        Schema::dropIfExists('employees');
    }
};