<?php

use App\Core\Enums\CourseRequestStatusEnum;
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
        Schema::create('add_course_requests', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_active')->default(true);
            $table->foreignId('student_id')->constrained('students')->restrictOnDelete();
            $table->foreignId('student_program_id');
            $table->foreignId('course_id')->constrained('courses')->restrictOnDelete(); // hoc phan sinh vien muon dky them
            $table->foreignId('registration_window_id')->constrained('registration_windows')->restrictOnDelete(); // dot dang ky
            $table->foreignId('desired_section_id')->nullable()->constrained('class_sections')->nullOnDelete(); // lop hoc phan muon dky
            $table->enum('status', CourseRequestStatusEnum::values())
                ->default(CourseRequestStatusEnum::PENDING->value)
                ->comment('pending: dang cho xu ly; approved: da duyet; rejected: da tu choi; cancelled: sinh vien da huy yeu cau');
            $table->dateTime('submitted_at')->nullable();
            $table->dateTime('cancelled_at')->nullable();
            $table->dateTime('processed_at')->nullable();
            $table->foreignId('processed_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('rejected_reason')->nullable();
            $table->string('result_note')->nullable();

            $table->string('user_name_created')->nullable();
            $table->string('user_name_updated')->nullable();
            $table->timestamps();

            $table->index(['student_id', 'status']);
            $table->index(['student_id', 'student_program_id'], 'add_requests_student_program_owner_idx');
            $table->index(['student_program_id', 'status'], 'add_course_requests_program_status_idx');
            $table->index(['registration_window_id', 'status']);
            $table->index(['status', 'submitted_at'], 'add_course_requests_status_submitted_idx');
            $table->index(['desired_section_id', 'status'], 'add_course_requests_section_status_idx');
            $table->index(['processed_by_user_id', 'status'], 'add_course_requests_processor_status_idx');
            $table->foreign(['student_id', 'student_program_id'], 'add_requests_student_program_owner_fk')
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
        Schema::dropIfExists('add_course_requests');
    }
};
