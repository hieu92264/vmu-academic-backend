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
        Schema::create('student_bills', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_active')->default(true);
            $table->foreignId('student_id')->constrained('students')->restrictOnDelete();
            $table->foreignId('student_program_id');
            $table->foreignId('term_id')->constrained('terms')->restrictOnDelete();
            $table->decimal('total_due', 14, 2)->default(0); // tong tien hoc phi
            $table->decimal('total_paid', 14, 2)->default(0); // tong tien da thanh toan

            $table->string('user_name_created')->nullable();
            $table->string('user_name_updated')->nullable();
            $table->timestamps();

            $table->unique(['student_program_id', 'term_id'], 'student_bills_program_term_unique');
            $table->index(['student_id', 'student_program_id'], 'student_bills_student_program_owner_idx');
            $table->index(['term_id', 'student_id'], 'student_bills_term_student_idx');
            $table->index(['term_id', 'student_program_id'], 'student_bills_term_program_idx');
            $table->foreign(['student_id', 'student_program_id'], 'student_bills_student_program_owner_fk')
                ->references(['student_id', 'id'])
                ->on('student_programs')
                ->restrictOnDelete();
        });

        DB::statement('ALTER TABLE student_bills ADD CONSTRAINT student_bills_amounts_check CHECK (total_due >= 0 AND total_paid >= 0)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_bills');
    }
};
