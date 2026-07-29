<?php

use App\Core\Enums\MajorDegreeEnum;
use App\Core\Enums\MajorProgramTypeEnum;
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
        Schema::create('majors', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_active')->default(true);
            $table->foreignId('department_id')->constrained('departments')->cascadeOnDelete();
            $table->foreignId('advisor_teacher_id')->constrained('teachers')->cascadeOnDelete();
            $table->string('code')->unique();
            $table->string('name');
            $table->enum('degree_level', MajorDegreeEnum::values())
                ->default(MajorDegreeEnum::UNDERGRADUATE->value)
                ->comment('UNDERGRADUATE: dai hoc; GRADUATE: thac si; DOCTORATE: tien si');
            $table->enum('program_type', MajorProgramTypeEnum::values())
                ->default(MajorProgramTypeEnum::STANDARD->value)
                ->comment('STANDARD: chuong trinh tieu chuan; ADVANCED: chuong trinh nang cao; INTERNATIONAL: chuong trinh quoc te');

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
        Schema::dropIfExists('majors');
    }
};
