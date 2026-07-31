<?php

use App\Core\Enums\AcademicLevelEnum;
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
        Schema::create('class_section_targets', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_active')->default(true);
            $table->foreignId('class_section_id')->constrained('class_sections')->restrictOnDelete();
            $table->foreignId('program_version_id')->nullable()->constrained('program_versions')->restrictOnDelete();
            $table->foreignId('intake_id')->nullable()->constrained('intakes')->restrictOnDelete();
            $table->enum('academic_level', AcademicLevelEnum::values())
                ->nullable()
                ->comment('YEAR_1: nam nhat; YEAR_2: nam hai; YEAR_3: nam ba; YEAR_4: nam tu; YEAR_5: nam nam');
            $table->enum('enrollment_type', EnrollmentTypeEnum::values())
                ->nullable()
                ->comment('NORMAL: dang ky hoc binh thuong; RETAKE: dang ky hoc lai; IMPROVE_GRADE: dang ky hoc cai thien; AHEAD_OF_PLAN: dang ky hoc vuot; SUMMER_TERM: dang ky hoc he; GRADUATION: dang ky tot nghiep; INTERNSHIP: dang ky thuc tap; SECOND_PROGRAM: dang ky chuong trinh hoc van bang 2');
            $table->string('notes')->nullable();

            $table->string('user_name_created')->nullable();
            $table->string('user_name_updated')->nullable();
            $table->timestamps();

            $table->index(['class_section_id', 'program_version_id', 'intake_id'], 'section_targets_section_version_intake_idx');
            $table->index(['program_version_id', 'intake_id', 'enrollment_type'], 'section_targets_version_intake_type_idx');
            $table->index(['class_section_id', 'enrollment_type'], 'section_targets_section_type_idx');
            $table->unique(['class_section_id', 'program_version_id', 'intake_id', 'academic_level', 'enrollment_type'], 'section_targets_scope_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('class_section_targets');
    }
};
