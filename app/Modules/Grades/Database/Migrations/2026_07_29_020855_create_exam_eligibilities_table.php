<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('exam_eligibilities', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_active')->default(true);
            $table->foreignId('enrollment_id')->constrained('enrollments')->restrictOnDelete();
            $table->decimal('attendance_rate'); // % diem danh
            $table->decimal('process_score')
                ->nullable()
                ->comment('Snapshot diem X tai thoi diem xet dieu kien thi; khong tu dong doi theo course_results.x_score');
            $table->boolean('eligible')->default(false); // du dieu kien du thi hay khong
            $table->string('reason')->nullable(); // ly do
            $table->dateTime('published_at')->nullable();

            $table->string('user_name_created')->nullable();
            $table->string('user_name_updated')->nullable();
            $table->timestamps();

            $table->unique('enrollment_id');
            $table->index(['eligible', 'published_at'], 'exam_eligibilities_eligible_published_idx');
        });

        DB::statement('ALTER TABLE exam_eligibilities ADD CONSTRAINT exam_eligibilities_attendance_rate_check CHECK (attendance_rate BETWEEN 0 AND 100)');
        DB::statement('ALTER TABLE exam_eligibilities ADD CONSTRAINT exam_eligibilities_process_score_check CHECK (process_score IS NULL OR process_score BETWEEN 0 AND 10)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exam_eligibilities');
    }
};
