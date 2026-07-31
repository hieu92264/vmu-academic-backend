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
        Schema::create('curriculum_course_group_items', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_active')->default(true);
            $table->foreignId('group_id');
            $table->foreignId('program_version_id');
            $table->foreignId('program_course_id');

            $table->string('user_name_created')->nullable();
            $table->string('user_name_updated')->nullable();
            $table->timestamps();

            $table->unique(['group_id', 'program_course_id'], 'curriculum_group_items_group_course_unique');
            $table->index(['group_id', 'program_version_id'], 'curriculum_group_items_group_version_idx');
            $table->index(['program_course_id', 'program_version_id'], 'curriculum_group_items_course_version_idx');
            $table->foreign(['group_id', 'program_version_id'], 'curriculum_group_items_group_version_fk')
                ->references(['id', 'program_version_id'])
                ->on('curriculum_course_groups')
                ->restrictOnDelete();
            $table->foreign(['program_course_id', 'program_version_id'], 'curriculum_group_items_course_version_fk')
                ->references(['id', 'program_version_id'])
                ->on('program_courses')
                ->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('curriculum_course_group_items');
    }
};
