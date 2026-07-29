<?php

use App\Core\Enums\KnowledgeBlockEnum;
use App\Core\Enums\RequirementTypeEnum;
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
        Schema::create('program_courses', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_active')->default(true);
            $table->foreignId('course_id')->constrained('courses')->onDelete('cascade');
            $table->foreignId('program_id')->constrained('programs')->onDelete('cascade');
            $table->integer('suggested_term')->nullable(); // ky hoc goi y
            $table->enum('knowledge_block', KnowledgeBlockEnum::values())
                ->default(KnowledgeBlockEnum::GENERAL_EDUCATION->value)
                ->comment('GENERAL_EDUCATION: kien thuc dai cuong; BASIC_MAJOR: co so nganh; MAJOR_CORE: kien thuc nganh; SPECIALIZED: chuyen nganh; INTERNSHIP_GRADUATION: thuc tap/tot nghiep; PHYSICAL_EDUCATION: giao duc the chat; DEFENSE_SECURITY: giao duc quoc phong an ninh');
            $table->enum('requirement_type', RequirementTypeEnum::values())
                ->default(RequirementTypeEnum::REQUIRED->value)
                ->comment('REQUIRED: tin chi bat buoc; NOT_REQUIRED: tin chi tu chon; OPTIONAL: khong bat buoc/bo tro');
            $table->boolean('counts_to_gpa')->default(true); // tinh vao diem trung binh

            $table->string('user_name_created')->nullable();
            $table->string('user_name_updated')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('program_courses');
    }
};
