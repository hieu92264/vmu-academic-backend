<?php

use App\Core\Enums\SectionTeacherRoleEnum;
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
        Schema::create('section_teachers', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_active')->default(true);
            $table->foreignId('class_section_id')->nullable()->constrained('class_sections')->nullOnDelete();
            $table->foreignId('teacher_id')->nullable()->constrained('teachers')->nullOnDelete();
            $table->enum('role', SectionTeacherRoleEnum::values())
                ->default(SectionTeacherRoleEnum::PRIMARY->value)
                ->comment('primary: phu trach chinh; assistant: tro giang/phu giang; substitute: day thay');
            $table->decimal('workload_percent', 5, 2)->nullable();

            $table->string('user_name_created')->nullable();
            $table->string('user_name_updated')->nullable();
            $table->timestamps();

            $table->unique(['class_section_id', 'teacher_id', 'role']);
            $table->index(['teacher_id', 'role'], 'section_teachers_teacher_role_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('section_teachers');
    }
};
