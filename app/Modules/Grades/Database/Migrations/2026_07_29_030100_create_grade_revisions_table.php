<?php

use App\Core\Enums\GradeRevisionStatusEnum;
use App\Core\Enums\GradeRevisionTypeEnum;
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
        Schema::create('grade_revisions', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_active')->default(true);
            $table->foreignId('course_result_id')->nullable()->constrained('course_results')->nullOnDelete();
            $table->foreignId('enrollment_id')->nullable()->constrained('enrollments')->nullOnDelete();
            $table->foreignId('grade_import_batch_id')->nullable()->constrained('grade_import_batches')->nullOnDelete();
            $table->foreignId('grade_import_row_id')->nullable()->constrained('grade_import_rows')->nullOnDelete();
            $table->foreignId('changed_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('revision_type', GradeRevisionTypeEnum::values())
                ->default(GradeRevisionTypeEnum::MANUAL_ADJUSTMENT->value)
                ->comment('import: cap nhat tu file import; manual_adjustment: sua diem thu cong; appeal: dieu chinh sau phuc khao; rollback: phuc hoi gia tri truoc do');
            $table->enum('status', GradeRevisionStatusEnum::values())
                ->default(GradeRevisionStatusEnum::APPLIED->value)
                ->comment('pending: dang cho duyet/xu ly; approved: da duyet chua ap dung; rejected: bi tu choi; applied: da ap dung; rolled_back: da rollback thay doi');
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->text('reason')->nullable();
            $table->dateTime('reviewed_at')->nullable();
            $table->dateTime('applied_at')->nullable();

            $table->string('user_name_created')->nullable();
            $table->string('user_name_updated')->nullable();
            $table->timestamps();

            $table->index(['course_result_id', 'revision_type']);
            $table->index(['enrollment_id', 'status']);
            $table->index(['grade_import_batch_id', 'status']);
            $table->index(['changed_by_user_id', 'applied_at'], 'grade_revisions_user_applied_idx');
            $table->index(['status', 'applied_at'], 'grade_revisions_status_applied_idx');
        });

        DB::statement('ALTER TABLE grade_revisions ADD CONSTRAINT grade_revisions_target_check CHECK (course_result_id IS NOT NULL OR enrollment_id IS NOT NULL OR grade_import_row_id IS NOT NULL)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('grade_revisions');
    }
};
