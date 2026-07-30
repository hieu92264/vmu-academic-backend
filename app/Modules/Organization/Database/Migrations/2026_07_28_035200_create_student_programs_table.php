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
        Schema::create('student_programs', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_active')->default(true);
            $table->foreignId('student_id')->nullable()->constrained('students')->nullOnDelete();
            $table->foreignId('program_id')->nullable()->constrained('programs')->nullOnDelete();
            $table->foreignId('intake_id')->nullable()->constrained('intakes')->nullOnDelete();
            $table->boolean('is_primary')->default(true);
            $table->string('status')->default('studying')->comment('studying: dang hoc; transferred: da chuyen; graduated: da tot nghiep; suspended: tam dung; ended: da ket thuc');
            $table->date('started_at')->nullable();
            $table->date('ended_at')->nullable();

            $table->string('user_name_created')->nullable();
            $table->string('user_name_updated')->nullable();
            $table->timestamps();

            $table->unique(['student_id', 'program_id', 'intake_id']);
            $table->index(['student_id', 'is_primary']);
            $table->index(['program_id', 'intake_id', 'status'], 'student_programs_program_intake_status_idx');
            $table->index(['intake_id', 'status'], 'student_programs_intake_status_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_programs');
    }
};
