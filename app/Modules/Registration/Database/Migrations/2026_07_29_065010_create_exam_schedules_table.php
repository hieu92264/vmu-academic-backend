<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void

//    bigint class_section_id FK
//        datetime exam_at
//        string location_text
//        string exam_type
//        string exam_round
//        string note
    {
        Schema::create('exam_schedules', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_active')->default(true);
            $table->foreignId('class_section_id')->constrained('class_sections')->restrictOnDelete();
            $table->dateTime('exam_at');
            $table->string('location_text')->nullable();
            $table->string('notes')->nullable();

            $table->string('user_name_created')->nullable();
            $table->string('user_name_updated')->nullable();
            $table->timestamps();

            $table->unique('class_section_id', 'exam_schedules_section_unique');
            $table->unique(['id', 'class_section_id'], 'exam_schedules_id_section_unique');
            $table->index(['exam_at'], 'exam_schedules_time_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exam_schedules');
    }
};
