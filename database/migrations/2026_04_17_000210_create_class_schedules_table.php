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
        if (! Schema::hasTable('class_schedules')) {
            Schema::create('class_schedules', function (Blueprint $table) {
                $table->id();
                $table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
                $table->foreignId('teacher_id')->constrained('teachers')->cascadeOnDelete();
                $table->string('grade', 50)->nullable();
                $table->string('section', 50)->nullable();
                $table->string('day_of_week', 20);
                $table->time('start_time');
                $table->time('end_time');
                $table->string('room', 80)->nullable();
                $table->string('status', 30)->default('active');
                $table->date('effective_from')->nullable();
                $table->date('effective_to')->nullable();
                $table->text('update_note')->nullable();
                $table->timestamps();

                $table->index(['teacher_id', 'day_of_week']);
                $table->index(['grade', 'section', 'day_of_week']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('class_schedules');
    }
};
