<?php

use App\Core\Enums\AcademicLevelEnum;
use App\Core\Enums\PerformanceEnum;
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
        Schema::create('term_results', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_active')->default(true);
            $table->foreignId('student_id')->constrained('students')->restrictOnDelete();
            $table->foreignId('student_program_id');
            $table->foreignId('term_id')->constrained('terms')->restrictOnDelete();
            $table->integer('registered_credits')->nullable();
            $table->integer('pass_credits')->nullable();
            $table->integer('accumulated_credits')->nullable(); // số tín chỉ tích luỹ đến thời điểm này
            $table->decimal('term_gpa')->nullable(); // GPA học kỳ hiện tại
            $table->decimal('cumulative_gpa')->nullable(); // GPA tổng đến thời điểm hiện tại
            $table->enum('academic_level', AcademicLevelEnum::values())
                ->nullable()
                ->comment('YEAR_1: nam nhat; YEAR_2: nam hai; YEAR_3: nam ba; YEAR_4: nam tu; YEAR_5: nam nam');
            $table->enum('performance_rank', PerformanceEnum::values())
                ->nullable()
                ->comment('EXCELLENT: xuat sac; VERY_GOOD: gioi; GOOD: kha; AVERAGE: trung binh; WEAK: yeu; POOR: kem');
            $table->dateTime('calculated_at')->nullable();

            $table->string('user_name_created')->nullable();
            $table->string('user_name_updated')->nullable();
            $table->timestamps();

            $table->unique(['student_program_id', 'term_id'], 'term_results_program_term_unique');
            $table->index(['student_id', 'student_program_id'], 'term_results_student_program_owner_idx');
            $table->index(['student_id', 'term_id'], 'term_results_student_term_idx');
            $table->index(['term_id', 'performance_rank'], 'term_results_term_performance_idx');
            $table->index(['term_id', 'academic_level'], 'term_results_term_level_idx');
            $table->foreign(['student_id', 'student_program_id'], 'term_results_student_program_owner_fk')
                ->references(['student_id', 'id'])
                ->on('student_programs')
                ->restrictOnDelete();
        });

        DB::statement('ALTER TABLE term_results ADD CONSTRAINT term_results_credits_check CHECK ((registered_credits IS NULL OR registered_credits >= 0) AND (pass_credits IS NULL OR pass_credits >= 0) AND (accumulated_credits IS NULL OR accumulated_credits >= 0) AND (registered_credits IS NULL OR pass_credits IS NULL OR pass_credits <= registered_credits))');
        DB::statement('ALTER TABLE term_results ADD CONSTRAINT term_results_gpa_check CHECK ((term_gpa IS NULL OR term_gpa BETWEEN 0 AND 4) AND (cumulative_gpa IS NULL OR cumulative_gpa BETWEEN 0 AND 4))');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('term_results');
    }
};
