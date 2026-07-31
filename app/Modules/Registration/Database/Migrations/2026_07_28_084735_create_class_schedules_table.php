<?php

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
        Schema::create('class_schedules', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_active')->default(true);
            $table->foreignId('class_section_id')->constrained('class_sections')->restrictOnDelete();
            $table->foreignId('classroom_id')->nullable()->constrained('classrooms')->nullOnDelete();
            $table->integer('weekday');
            $table->integer('start_period')->default(1); // học từ tiết 1
            $table->integer('period_count')->default(1); // học bao nhiêu tiết
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->enum('teaching_mode', TeachingModeEnum::values())
                ->default(TeachingModeEnum::OFFLINE->value)
                ->comment('OFFLINE: hoc truc tiep; ONLINE: hoc truc tuyen; BLENDED: ket hop truc tiep va truc tuyen');

            $table->string('user_name_created')->nullable();
            $table->string('user_name_updated')->nullable();
            $table->timestamps();

            $table->index(['class_section_id', 'weekday'], 'class_schedules_section_weekday_idx');
            $table->index(['classroom_id', 'weekday', 'start_date', 'end_date'], 'class_schedules_room_weekday_dates_idx');
        });

        DB::statement('ALTER TABLE class_schedules ADD CONSTRAINT class_schedules_weekday_check CHECK (weekday BETWEEN 1 AND 7)');
        DB::statement('ALTER TABLE class_schedules ADD CONSTRAINT class_schedules_period_check CHECK (start_period > 0 AND period_count > 0)');
        DB::statement('ALTER TABLE class_schedules ADD CONSTRAINT class_schedules_date_range_check CHECK (end_date IS NULL OR start_date <= end_date)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('class_schedules');
    }
};
