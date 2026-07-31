<?php

use App\Core\Enums\RegistrationAttemptActionEnum;
use App\Core\Enums\RegistrationAttemptFailureCodeEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('registration_attempts', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_active')->default(true);
            $table->foreignId('student_id')->nullable()->constrained('students')->nullOnDelete();
            $table->foreignId('student_program_id')->nullable();
            $table->foreignId('class_section_id')->nullable()->constrained('class_sections')->nullOnDelete();
            $table->foreignId('registration_window_id')->nullable()->constrained('registration_windows')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('action', RegistrationAttemptActionEnum::values())
                ->comment('register: dang ky hoc phan; add_course: dang ky bo sung hoc phan; drop_course: rut hoc phan; cancel: huy dang ky/yeu cau');
            $table->boolean('succeeded')->default(false);
            $table->enum('failure_code', RegistrationAttemptFailureCodeEnum::values())
                ->nullable()
                ->comment('schedule_conflict: trung lich; class_full: lop het cho; missing_prerequisite: thieu hoc phan tien quyet; credit_limit_exceeded: vuot gioi han tin chi; tuition_debt: no hoc phi; registration_window_closed: ngoai dot dang ky; duplicate_enrollment: dang ky trung; unknown: ly do khac');
            $table->text('failure_message')->nullable();
            $table->dateTime('attempted_at')->nullable();

            $table->string('user_name_created')->nullable();
            $table->string('user_name_updated')->nullable();
            $table->timestamps();

            $table->index(['student_id', 'attempted_at']);
            $table->index(['student_id', 'student_program_id'], 'reg_attempts_student_program_owner_idx');
            $table->index(['student_program_id', 'attempted_at'], 'registration_attempts_program_attempted_idx');
            $table->index(['class_section_id', 'succeeded']);
            $table->index(['registration_window_id', 'succeeded']);
            $table->index(['failure_code', 'attempted_at']);
            $table->index(['user_id', 'attempted_at'], 'registration_attempts_user_attempted_idx');
            $table->index(['action', 'succeeded', 'attempted_at'], 'registration_attempts_action_success_idx');
            $table->foreign(['student_id', 'student_program_id'], 'reg_attempts_student_program_owner_fk')
                ->references(['student_id', 'id'])
                ->on('student_programs')
                ->restrictOnDelete();
        });

        DB::statement('ALTER TABLE registration_attempts ADD CONSTRAINT registration_attempts_program_student_check CHECK (student_program_id IS NULL OR student_id IS NOT NULL)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registration_attempts');
    }
};
