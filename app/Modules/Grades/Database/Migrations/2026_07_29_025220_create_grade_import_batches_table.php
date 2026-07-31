<?php

use App\Core\Enums\GradeImportTypeEnum;
use App\Core\Enums\GradeImportStatusEnum;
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
        Schema::create('grade_import_batches', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_active')->default(true);
            $table->foreignId('class_section_id')->constrained('class_sections')->restrictOnDelete();
            $table->foreignId('teacher_id')->constrained('teachers')->restrictOnDelete();
            $table->enum('import_type', GradeImportTypeEnum::values())
                ->comment('X_SCORE: diem qua trinh; Y_SCORE: diem thi/diem cuoi ky; PASS_FAIL: diem dat/khong dat');
            $table->enum('status', GradeImportStatusEnum::values())
                ->default(GradeImportStatusEnum::DRAFT->value)
                ->comment('draft: moi tao, chua xu ly; processing: dang kiem tra/import du lieu; completed: import xong; failed: import that bai; published: da cong bo ket qua; rolled_back: da rollback batch');
            $table->string('file_path');
            $table->string('file_hash', 64)->nullable()->index();
            $table->unsignedInteger('total_rows')->default(0);
            $table->unsignedInteger('success_rows')->default(0);
            $table->unsignedInteger('failed_rows')->default(0);
            $table->dateTime('started_at')->nullable();
            $table->dateTime('completed_at')->nullable();
            $table->dateTime('published_at')->nullable();
            $table->dateTime('locked_at')->nullable();
            $table->string('notes')->nullable();

            $table->string('user_name_created')->nullable();
            $table->string('user_name_updated')->nullable();
            $table->timestamps();

            $table->index(['class_section_id', 'import_type', 'status'], 'grade_import_batches_section_type_status_idx');
            $table->index(['teacher_id', 'status'], 'grade_import_batches_teacher_status_idx');
            $table->index(['status', 'created_at'], 'grade_import_batches_status_created_idx');
        });

        DB::statement('ALTER TABLE grade_import_batches ADD CONSTRAINT grade_import_batches_rows_check CHECK (success_rows + failed_rows <= total_rows)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('grade_import_batches');
    }
};
