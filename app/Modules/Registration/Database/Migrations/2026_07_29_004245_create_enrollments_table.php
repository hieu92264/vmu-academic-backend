<?php

use App\Core\Enums\EnrollmentStatus;
use App\Core\Enums\EnrollmentTypeEnum;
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
        Schema::create('enrollments', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_active')->default(true);
            $table->foreignId('student_id')->constrained('students')->restrictOnDelete();
            $table->foreignId('student_program_id');
            $table->foreignId('class_section_id')->constrained('class_sections')->restrictOnDelete();
            $table->foreignId('registration_window_id')->nullable()->constrained('registration_windows')->nullOnDelete();
            $table->enum('enrollment_type', EnrollmentTypeEnum::values())
                ->default(EnrollmentTypeEnum::NORMAL->value)
                ->comment('NORMAL: dang ky hoc binh thuong; RETAKE: dang ky hoc lai; IMPROVE_GRADE: dang ky hoc cai thien; AHEAD_OF_PLAN: dang ky hoc vuot; SUMMER_TERM: dang ky hoc he; GRADUATION: dang ky tot nghiep; INTERNSHIP: dang ky thuc tap; SECOND_PROGRAM: dang ky van bang 2');
            $table->dateTime('enrollment_at')->nullable();
            $table->enum('status', EnrollmentStatus::values())
                ->default(EnrollmentStatus::ENROLLED->value)
                ->comment('ENROLLED: dang ky thanh cong; CANCELED: huy dang ky; DROPPED: rut/huy khoi lop');

            $table->string('user_name_created')->nullable();
            $table->string('user_name_updated')->nullable();
            $table->timestamps();

            $table->unique(['student_id', 'class_section_id']);
            $table->unique(['id', 'class_section_id'], 'enrollments_id_section_unique');
            $table->index(['student_id', 'student_program_id'], 'enrollments_student_program_owner_idx');
            $table->index(['student_program_id', 'status', 'enrollment_at'], 'enrollments_student_program_status_time_idx');
            $table->index(['student_id', 'status', 'enrollment_at'], 'enrollments_student_status_time_idx');
            $table->index(['class_section_id', 'status'], 'enrollments_section_status_idx');
            $table->index(['registration_window_id', 'status'], 'enrollments_window_status_idx');
            $table->foreign(['student_id', 'student_program_id'], 'enrollments_student_program_owner_fk')
                ->references(['student_id', 'id'])
                ->on('student_programs')
                ->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('enrollments');
    }
};
