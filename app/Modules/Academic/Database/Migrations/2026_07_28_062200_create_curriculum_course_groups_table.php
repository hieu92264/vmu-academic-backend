<?php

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
        Schema::create('curriculum_course_groups', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_active')->default(true);
            $table->foreignId('program_version_id')->constrained('program_versions')->restrictOnDelete();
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

            $table->unique(['program_version_id', 'code'], 'curriculum_groups_version_code_unique');
            $table->unique(['id', 'program_version_id'], 'curriculum_groups_id_version_unique');
        });

        DB::statement('ALTER TABLE curriculum_course_groups ADD CONSTRAINT curriculum_course_groups_limits_check CHECK ((minimum_courses IS NULL OR minimum_courses >= 0) AND (maximum_courses IS NULL OR maximum_courses >= 0) AND (minimum_credits IS NULL OR minimum_credits >= 0) AND (maximum_credits IS NULL OR maximum_credits >= 0) AND (minimum_courses IS NULL OR maximum_courses IS NULL OR minimum_courses <= maximum_courses) AND (minimum_credits IS NULL OR maximum_credits IS NULL OR minimum_credits <= maximum_credits))');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('curriculum_course_groups');
    }
};
