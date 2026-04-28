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
        if (! Schema::hasTable('students')) {
            Schema::create('students', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('email')->unique();
                $table->string('role')->default('student');
                $table->boolean('status')->default(true);
                $table->string('phone', 30)->nullable();
                $table->date('date_of_birth')->nullable();
                $table->string('gender', 20)->nullable();
                $table->string('address')->nullable();
                $table->string('guardian_name')->nullable();
                $table->string('guardian_phone', 30)->nullable();
                $table->string('admission_number')->unique();
                $table->string('grade')->nullable();
                $table->string('section')->nullable();
                $table->date('admission_date')->nullable();
                $table->string('admission_status')->default('pending');
                $table->timestamp('email_verified_at')->nullable();
                $table->string('password');
                $table->rememberToken();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
