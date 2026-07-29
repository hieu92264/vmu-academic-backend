<?php

use App\Core\Enums\CourseTypeEnum;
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
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_active')->default(true);
            $table->foreignId('department_id')->constrained('departments')->onDelete('cascade');
            $table->string('code')->unique();
            $table->string('old_code')->nullable();
            $table->string('name');
            $table->integer('credits')->nullable(); // so tin chi
            $table->enum('course_type', CourseTypeEnum::values())
                ->default(CourseTypeEnum::NORMAL->value)
                ->comment('normal: hoc phan thong thuong; physical_education: giao duc the chat; defense_security: giao duc quoc phong - an ninh; internship: thuc tap; project: do an/bai tap lon; graduation_thesis: khoa luan/do an tot nghiep');
            $table->json('prerequisite_course_codes')->nullable();
            $table->json('replacement_course_codes')->nullable();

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
        Schema::dropIfExists('courses');
    }
};
