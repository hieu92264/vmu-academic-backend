<?php

use App\Core\Enums\GradeImportRowStatusEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('grade_import_rows', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_active')->default(true);
            $table->foreignId('grade_import_batch_id')->nullable()->constrained('grade_import_batches')->nullOnDelete();
            $table->unsignedInteger('row_number');
            $table->string('student_code')->nullable()->index();
            $table->foreignId('enrollment_id')->nullable()->constrained('enrollments')->nullOnDelete();
            $table->json('raw_data')->nullable();
            $table->json('normalized_data')->nullable();
            $table->enum('status', GradeImportRowStatusEnum::values())
                ->default(GradeImportRowStatusEnum::PENDING->value)
                ->comment('pending: chua xu ly; valid: hop le sau khi kiem tra; imported: da ghi ket qua diem; failed: co loi; skipped: bo qua co chu dich');
            $table->text('error_message')->nullable();

            $table->string('user_name_created')->nullable();
            $table->string('user_name_updated')->nullable();
            $table->timestamps();

            $table->unique(['grade_import_batch_id', 'row_number']);
            $table->index(['grade_import_batch_id', 'status']);
            $table->index(['grade_import_batch_id', 'student_code'], 'grade_import_rows_batch_student_idx');
            $table->index(['enrollment_id', 'status']);
            $table->index(['status', 'created_at'], 'grade_import_rows_status_created_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('grade_import_rows');
    }
};
