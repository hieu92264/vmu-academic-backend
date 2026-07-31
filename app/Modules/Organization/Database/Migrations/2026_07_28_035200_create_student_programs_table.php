<?php

use App\Core\Enums\StudentProgramStatusEnum;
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
        Schema::create('student_programs', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_active')->default(true);
            $table->foreignId('student_id')->constrained('students')->restrictOnDelete();
            $table->foreignId('program_version_id')->constrained('program_versions')->restrictOnDelete();
            $table->foreignId('intake_id')->constrained('intakes')->restrictOnDelete();
            $table->boolean('is_primary')->default(true);
            $table->unsignedBigInteger('primary_student_id')
                ->nullable()
                ->storedAs('CASE WHEN is_primary THEN student_id ELSE NULL END');
            $table->enum('status', StudentProgramStatusEnum::values())
                ->default(StudentProgramStatusEnum::STUDYING->value)
                ->comment('studying: dang hoc; transferred: da chuyen; graduated: da tot nghiep; suspended: tam dung; ended: da ket thuc');
            $table->date('started_at')->nullable();
            $table->date('ended_at')->nullable();

            $table->string('user_name_created')->nullable();
            $table->string('user_name_updated')->nullable();
            $table->timestamps();

            $table->unique(['student_id', 'program_version_id', 'intake_id'], 'student_programs_student_version_intake_unique');
            $table->unique(['student_id', 'id'], 'student_programs_student_id_id_unique');
            $table->unique('primary_student_id', 'student_programs_one_primary_unique');
            $table->index(['student_id', 'is_primary']);
            $table->index(['program_version_id', 'intake_id', 'status'], 'student_programs_version_intake_status_idx');
            $table->index(['intake_id', 'status'], 'student_programs_intake_status_idx');
        });

        DB::statement('ALTER TABLE student_programs ADD CONSTRAINT student_programs_date_range_check CHECK (ended_at IS NULL OR started_at IS NULL OR started_at <= ended_at)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_programs');
    }
};
