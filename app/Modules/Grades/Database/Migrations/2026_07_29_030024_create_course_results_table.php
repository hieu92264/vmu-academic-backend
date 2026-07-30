<?php

use App\Core\Enums\AssessmentTypeEnum;
use App\Core\Enums\CourseResultStatusEnum;
use App\Core\Enums\LetterGradeEnum;
use App\Core\Enums\SpecialGradeCodeEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('course_results', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_active')->default(true);
            $table->foreignId('enrollment_id')->nullable()->constrained('enrollments')->nullOnDelete();
            $table->enum('assessment_type', AssessmentTypeEnum::values())
                ->default(AssessmentTypeEnum::TYPE_1->value)
                ->comment('Z = 0.5X + 0.5Y; Z = Y; Z = X; Z = PASS/FAIL');
            $table->enum('result_status', CourseResultStatusEnum::values())
                ->default(CourseResultStatusEnum::NORMAL->value)
                ->comment('normal: ket qua diem thong thuong; incomplete: I - hoan thi co phep; recognized: R - mien hoc va cong nhan tin chi; exempted: M - mien thi hoac diem thuong; not_eligible: khong du dieu kien du thi; banned: cam thi; absent_without_permission: vang thi khong phep');
            $table->decimal('x_score')->nullable();
            $table->decimal('y_score')->nullable();
            $table->decimal('z_score')->nullable();
            $table->enum('letter_grade', LetterGradeEnum::values())
                ->nullable()
                ->comment('A+: diem A+; A: diem A; A-: diem A-; B+: diem B+; B: diem B; B-: diem B-; C+: diem C+; C: diem C; C-: diem C-; D+: diem D+; D: diem D; D-: diem D-; F: diem F');
            $table->enum('special_grade_code', SpecialGradeCodeEnum::values())
                ->nullable()
                ->comment('I: hoan thi co phep; R: mien hoc va cong nhan tin chi; M: mien thi hoac diem thuong');
            $table->date('completion_deadline')
                ->nullable()
                ->comment('Han hoan thien cho diem I/hoan thi co phep');
            $table->decimal('grade_point')->nullable();
            $table->boolean('passed')->nullable();
            $table->boolean('counts_to_gpa')->default(true);

            $table->foreignId('x_import_batch_id')->nullable()->constrained('grade_import_batches')->nullOnDelete();
            $table->foreignId('y_import_batch_id')->nullable()->constrained('grade_import_batches')->nullOnDelete();
            $table->foreignId('pass_fail_import_batch_id')->nullable()->constrained('grade_import_batches')->nullOnDelete();
            $table->foreignId('last_updated_by_user_id')->nullable()->constrained('users')->nullOnDelete();

            $table->string('user_name_created')->nullable();
            $table->string('user_name_updated')->nullable();
            $table->timestamps();

            $table->unique('enrollment_id');
            $table->index(['result_status', 'counts_to_gpa'], 'course_results_status_gpa_idx');
            $table->index(['special_grade_code', 'completion_deadline'], 'course_results_special_deadline_idx');
            $table->index(['last_updated_by_user_id', 'updated_at'], 'course_results_user_updated_idx');
        });

        DB::statement('ALTER TABLE course_results ADD CONSTRAINT course_results_x_score_check CHECK (x_score IS NULL OR x_score BETWEEN 0 AND 10)');
        DB::statement('ALTER TABLE course_results ADD CONSTRAINT course_results_y_score_check CHECK (y_score IS NULL OR y_score BETWEEN 0 AND 10)');
        DB::statement('ALTER TABLE course_results ADD CONSTRAINT course_results_z_score_check CHECK (z_score IS NULL OR z_score BETWEEN 0 AND 10)');
        DB::statement('ALTER TABLE course_results ADD CONSTRAINT course_results_grade_point_check CHECK (grade_point IS NULL OR grade_point BETWEEN 0 AND 4)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course_results');
    }
};
