<?php

use App\Core\Enums\AssessmentTypeEnum;
use App\Core\Enums\TeachingModeEnum;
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
        Schema::create('course_syllabi', function (Blueprint $table) { // de cuong/ chi tiet mon hoc
            $table->id();
            $table->boolean('is_active')->default(true);
            $table->foreignId('course_id')->unique()->constrained('courses')->restrictOnDelete();
            $table->enum('assessment_type', AssessmentTypeEnum::values())
                ->default(AssessmentTypeEnum::TYPE_1->value)
                ->comment('Z = 0.5X + 0.5Y; Z = Y; Z = X; Z = PASS/FAIL');
            $table->enum('teaching_mode', TeachingModeEnum::values())
                ->default(TeachingModeEnum::OFFLINE->value)
                ->comment('OFFLINE: hoc truc tiep; ONLINE: hoc truc tuyen; BLENDED: ket hop truc tiep va truc tuyen');
            $table->decimal('attendance_required', 5, 2)->default(80); // so % tiet hoc can tham du

            $table->string('user_name_created')->nullable();
            $table->string('user_name_updated')->nullable();
            $table->timestamps();
        });

        DB::statement('ALTER TABLE course_syllabi ADD CONSTRAINT course_syllabi_attendance_required_check CHECK (attendance_required BETWEEN 0 AND 100)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course_syllabi');
    }
};
