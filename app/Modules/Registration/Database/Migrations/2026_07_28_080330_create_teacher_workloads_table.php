<?php

use App\Core\Enums\TeacherWorkloadStatusEnum;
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
        Schema::create('teacher_workloads', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_active')->default(true);
            $table->foreignId('teacher_id')->constrained('teachers')->restrictOnDelete();
            $table->foreignId('term_id')->constrained('terms')->restrictOnDelete();
            $table->decimal('minimum_periods', 6, 2)->nullable();
            $table->decimal('standard_periods', 6, 2)->default(0);
            $table->decimal('maximum_periods', 6, 2)->nullable();
            $table->decimal('assigned_periods', 6, 2)->default(0);
            $table->boolean('allow_overload')->default(false);
            $table->enum('status', TeacherWorkloadStatusEnum::values())
                ->default(TeacherWorkloadStatusEnum::DRAFT->value)
                ->comment('draft: du kien phan cong; confirmed: da xac nhan; locked: da khoa sau khi chot ke hoach');
            $table->string('notes')->nullable();

            $table->string('user_name_created')->nullable();
            $table->string('user_name_updated')->nullable();
            $table->timestamps();

            $table->unique(['teacher_id', 'term_id']);
            $table->index(['term_id', 'status'], 'teacher_workloads_term_status_idx');
            $table->index(['teacher_id', 'status'], 'teacher_workloads_teacher_status_idx');
        });

        DB::statement('ALTER TABLE teacher_workloads ADD CONSTRAINT teacher_workloads_periods_check CHECK ((minimum_periods IS NULL OR minimum_periods >= 0) AND standard_periods >= 0 AND (maximum_periods IS NULL OR maximum_periods >= 0) AND assigned_periods >= 0 AND (minimum_periods IS NULL OR maximum_periods IS NULL OR minimum_periods <= maximum_periods) AND (maximum_periods IS NULL OR assigned_periods <= maximum_periods OR allow_overload = TRUE))');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teacher_workloads');
    }
};
