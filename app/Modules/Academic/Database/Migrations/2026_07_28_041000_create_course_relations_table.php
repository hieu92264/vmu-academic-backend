<?php

use App\Core\Enums\CourseRelationTypeEnum;
use App\Core\Enums\LetterGradeEnum;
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
        Schema::create('course_relations', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_active')->default(true);
            $table->foreignId('course_id')->constrained('courses')->restrictOnDelete();
            $table->foreignId('related_course_id')->constrained('courses')->restrictOnDelete();
            $table->foreignId('program_version_id')->constrained('program_versions')->restrictOnDelete();
            $table->enum('relation_type', CourseRelationTypeEnum::values())
                ->comment('prerequisite: tien quyet; prior: hoc truoc; corequisite: song hanh; equivalent: tuong duong; replacement: thay the');
            $table->enum('minimum_letter_grade', LetterGradeEnum::values())
                ->nullable()
                ->comment('A+: diem A+; A: diem A; A-: diem A-; B+: diem B+; B: diem B; B-: diem B-; C+: diem C+; C: diem C; C-: diem C-; D+: diem D+; D: diem D; D-: diem D-; F: diem F');

            $table->string('user_name_created')->nullable();
            $table->string('user_name_updated')->nullable();
            $table->timestamps();

            $table->unique(['course_id', 'related_course_id', 'relation_type', 'program_version_id'], 'course_relations_unique');
            $table->index(['course_id', 'relation_type']);
            $table->index(['program_version_id', 'course_id', 'relation_type'], 'course_relations_version_course_type_idx');
            $table->index(['program_version_id', 'related_course_id'], 'course_relations_version_related_idx');
            $table->index(['related_course_id', 'relation_type'], 'course_relations_related_type_idx');
        });

        DB::statement('ALTER TABLE course_relations ADD CONSTRAINT course_relations_not_self_check CHECK (course_id <> related_course_id)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course_relations');
    }
};
