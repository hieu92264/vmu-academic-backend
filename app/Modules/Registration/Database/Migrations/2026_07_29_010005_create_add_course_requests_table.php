<?php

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
        Schema::create('add_course_requests', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_active')->default(true);
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->foreignId('course_id')->constrained('courses')->onDelete('cascade'); // hoc phan sinh vien muon dky them
            $table->foreignId('registration_window_id')->constrained('registration_windows')->onDelete('cascade'); //dot dang ky
            $table->foreignId('desired_section_id')->constrained('class_sections')->onDelete('cascade'); // lop hoc phan muon dky
            $table->dateTime('submitted_at')->nullable();
            $table->string('result_note')->nullable();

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
        Schema::dropIfExists('add_course_requests');
    }
};
