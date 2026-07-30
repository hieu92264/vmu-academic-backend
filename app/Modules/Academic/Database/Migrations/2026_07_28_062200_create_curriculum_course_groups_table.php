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
        Schema::create('curriculum_course_groups', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_active')->default(true);
            $table->foreignId('program_id')->nullable()->constrained('programs')->nullOnDelete();
            $table->string('code')->nullable();
            $table->string('name');
            $table->integer('minimum_courses')->nullable();
            $table->integer('minimum_credits')->nullable();
            $table->integer('maximum_courses')->nullable();
            $table->integer('maximum_credits')->nullable();
            $table->string('notes')->nullable();

            $table->string('user_name_created')->nullable();
            $table->string('user_name_updated')->nullable();
            $table->timestamps();

            $table->unique(['program_id', 'code']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('curriculum_course_groups');
    }
};
