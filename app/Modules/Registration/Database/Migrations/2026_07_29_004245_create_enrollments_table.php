<?php

use App\Core\Enums\EnrollmentStatus;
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
        Schema::create('enrollments', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_active')->default(true);
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('class_section_id')->constrained('class_sections')->cascadeOnDelete();
            $table->foreignId('registration_window_id')->constrained('registration_windows')->cascadeOnDelete();
            $table->enum('enrollment_type', EnrollmentTypeEnum::values())
                ->default(EnrollmentTypeEnum::NORMAL->value)
                ->comment('NORMAL: dang ky hoc binh thuong; RETAKE: dang ky hoc lai; IMPROVE_GRADE: dang ky hoc cai thien; AHEAD_OF_PLAN: dang ky hoc vuot; SUMMER_TERM: dang ky hoc he; GRADUATION: dang ky tot nghiep; INTERNSHIP: dang ky thuc tap; SECOND_PROGRAM: dang ky van bang 2');
            $table->dateTime('enrollment_at')->nullable();
            $table->enum('status', EnrollmentStatus::values())
                ->default(EnrollmentStatus::ENROLLED->value)
                ->comment('ENROLLED: dang ky thanh cong; CANCELED: huy dang ky; DROPPED: rut/huy khoi lop');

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
        Schema::dropIfExists('enrollments');
    }
};
