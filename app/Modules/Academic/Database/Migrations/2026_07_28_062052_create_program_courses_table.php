<?php

use App\Core\Enums\KnowledgeBlockEnum;
use App\Core\Enums\RequirementTypeEnum;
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
        Schema::create('program_courses', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_active')->default(true);
            $table->foreignId('program_version_id')->constrained('program_versions')->restrictOnDelete();
            $table->foreignId('course_id')->constrained('courses')->restrictOnDelete();
            $table->unsignedTinyInteger('credits');
            $table->integer('suggested_term')->nullable(); // ky hoc goi y
            $table->enum('knowledge_block', KnowledgeBlockEnum::values())
                ->default(KnowledgeBlockEnum::GENERAL_EDUCATION->value)
                ->comment('GENERAL_EDUCATION: kien thuc dai cuong; BASIC_MAJOR: co so nganh; MAJOR_CORE: kien thuc nganh; SPECIALIZED: chuyen nganh; INTERNSHIP_GRADUATION: thuc tap/tot nghiep; PHYSICAL_EDUCATION: giao duc the chat; DEFENSE_SECURITY: giao duc quoc phong an ninh');
            $table->enum('requirement_type', RequirementTypeEnum::values())
                ->default(RequirementTypeEnum::REQUIRED->value)
                ->comment('required: bat buoc; elective: tu chon trong khung chuong trinh; optional: tuy chon them/bo tro');
            $table->boolean('counts_to_gpa')->default(true); // tinh vao diem trung binh

            $table->string('user_name_created')->nullable();
            $table->string('user_name_updated')->nullable();
            $table->timestamps();

            $table->unique(['program_version_id', 'course_id'], 'program_courses_version_course_unique');
            $table->unique(['id', 'program_version_id'], 'program_courses_id_version_unique');
            $table->index(['program_version_id', 'suggested_term', 'requirement_type'], 'program_courses_version_plan_idx');
            $table->index(['course_id', 'requirement_type'], 'program_courses_course_req_idx');
        });

        DB::statement('ALTER TABLE program_courses ADD CONSTRAINT program_courses_credits_check CHECK (credits >= 0)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('program_courses');
    }
};
