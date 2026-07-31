<?php

use App\Core\Enums\TeacherAvailabilityTypeEnum;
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
        Schema::create('teacher_availabilities', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_active')->default(true);
            $table->foreignId('teacher_id')->constrained('teachers')->restrictOnDelete();
            $table->foreignId('term_id')->constrained('terms')->restrictOnDelete();
            $table->integer('weekday');
            $table->integer('start_period');
            $table->integer('end_period');
            $table->enum('availability_type', TeacherAvailabilityTypeEnum::values())
                ->default(TeacherAvailabilityTypeEnum::AVAILABLE->value)
                ->comment('available: co the day; unavailable: khong the day; preferred: uu tien/muon day');
            $table->date('effective_from')->nullable();
            $table->date('effective_to')->nullable();
            $table->dateTime('reported_at')->nullable();
            $table->foreignId('recorded_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('notes')->nullable();

            $table->string('user_name_created')->nullable();
            $table->string('user_name_updated')->nullable();
            $table->timestamps();

            $table->index(['teacher_id', 'term_id', 'weekday', 'start_period', 'end_period'], 'teacher_availability_slot_idx');
            $table->index(['term_id', 'weekday', 'availability_type'], 'teacher_availability_term_day_type_idx');
            $table->index(['recorded_by_user_id', 'reported_at'], 'teacher_availability_recorder_idx');
        });

        DB::statement('ALTER TABLE teacher_availabilities ADD CONSTRAINT teacher_availabilities_weekday_check CHECK (weekday BETWEEN 1 AND 7)');
        DB::statement('ALTER TABLE teacher_availabilities ADD CONSTRAINT teacher_availabilities_period_check CHECK (start_period > 0 AND end_period > 0 AND start_period <= end_period)');
        DB::statement('ALTER TABLE teacher_availabilities ADD CONSTRAINT teacher_availabilities_effective_range_check CHECK (effective_to IS NULL OR effective_from IS NULL OR effective_from <= effective_to)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teacher_availabilities');
    }
};
