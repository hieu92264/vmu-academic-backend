<?php

use App\Core\Enums\TeacherDegreeEnum;
use App\Core\Enums\GenderEnum;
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
        Schema::create('teachers', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_active')->default(true);
            $table->foreignId('user_id')
                ->nullable()
                ->unique()
                ->constrained('users')
                ->nullOnDelete();
            $table->foreignId('department_id')
                ->nullable()
                ->constrained('departments')
                ->nullOnDelete();
            $table->string('full_name');
            $table->enum('gender', GenderEnum::values())
                ->default(GenderEnum::MALE->value)
                ->comment('male: nam; female: nu; other: khac');
            $table->enum('degree', TeacherDegreeEnum::values())
                ->default(TeacherDegreeEnum::BACHELOR->value)
                ->comment('bachelor: cu nhan; engineer: ky su; master: thac si; doctor: tien si; associate_prof: pho giao su; professor: giao su; other: khac');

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
        Schema::dropIfExists('teachers');
    }
};
