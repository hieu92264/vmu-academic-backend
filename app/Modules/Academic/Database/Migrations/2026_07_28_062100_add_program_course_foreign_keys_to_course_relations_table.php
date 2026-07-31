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
        Schema::table('course_relations', function (Blueprint $table) {
            $table->foreign(['program_version_id', 'course_id'], 'course_relations_program_course_fk')
                ->references(['program_version_id', 'course_id'])
                ->on('program_courses')
                ->restrictOnDelete();
            $table->foreign(['program_version_id', 'related_course_id'], 'course_relations_related_program_course_fk')
                ->references(['program_version_id', 'course_id'])
                ->on('program_courses')
                ->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('course_relations', function (Blueprint $table) {
            $table->dropForeign('course_relations_related_program_course_fk');
            $table->dropForeign('course_relations_program_course_fk');
        });
    }
};
