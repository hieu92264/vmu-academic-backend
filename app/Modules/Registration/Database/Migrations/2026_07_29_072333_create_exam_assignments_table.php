<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('exam_assignments', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_active')->default(true);
            $table->foreignId('exam_schedule_id')->constrained('exam_schedules')->restrictOnDelete();
            $table->foreignId('enrollment_id')->constrained('enrollments')->restrictOnDelete();
            $table->string('exam_room_code')->nullable();
            $table->string('candidate_number');
            $table->string('seat_number')->nullable();
            $table->string('notes')->nullable();

            $table->string('user_name_created')->nullable();
            $table->string('user_name_updated')->nullable();
            $table->timestamps();

            $table->unique(['exam_schedule_id', 'enrollment_id']);
            $table->unique(['exam_schedule_id', 'candidate_number']);
            $table->unique(['exam_schedule_id', 'exam_room_code', 'seat_number'], 'exam_assignments_schedule_room_seat_unique');
            $table->index(['enrollment_id', 'exam_schedule_id'], 'exam_assignments_enrollment_schedule_idx');
            $table->index(['exam_room_code', 'seat_number'], 'exam_assignments_room_seat_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exam_assignments');
    }
};
