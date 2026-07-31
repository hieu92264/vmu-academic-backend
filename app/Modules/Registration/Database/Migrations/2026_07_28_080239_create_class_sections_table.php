<?php

use App\Core\Enums\ClassSectionStatusEnum;
use App\Core\Enums\ClassSectionTypeEnum;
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
        Schema::create('class_sections', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_active')->default(true);
            $table->foreignId('course_id')->constrained('courses')->restrictOnDelete();
            $table->foreignId('term_id')->constrained('terms')->restrictOnDelete();
            $table->string('code')->unique();
            $table->enum('section_type', ClassSectionTypeEnum::values())
                ->default(ClassSectionTypeEnum::LECTURE->value)
                ->comment('LECTURE: ly thuyet; PRACTICE: thuc hanh; LAB: thi nghiem; INTERNSHIP: thuc tap; ONLINE: truc tuyen');
            $table->enum('status', ClassSectionStatusEnum::values())
                ->default(ClassSectionStatusEnum::DRAFT->value)
                ->comment('draft: moi tao; open: dang mo dang ky; closed: dong dang ky; cancelled: da huy; in_progress: dang hoc; completed: da hoan thanh');
            $table->integer('min_students')->default(0);
            $table->integer('max_students')->default(0);
            $table->integer('current_students')->default(0);

            $table->string('user_name_created')->nullable();
            $table->string('user_name_updated')->nullable();
            $table->timestamps();

            $table->index(['term_id', 'course_id'], 'class_sections_term_course_idx');
            $table->index(['term_id', 'section_type'], 'class_sections_term_type_idx');
            $table->index(['term_id', 'status'], 'class_sections_term_status_idx');
        });

        DB::statement('ALTER TABLE class_sections ADD CONSTRAINT class_sections_student_limits_check CHECK (min_students >= 0 AND max_students >= 0 AND current_students >= 0 AND min_students <= max_students AND current_students <= max_students)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('class_sections');
    }
};
