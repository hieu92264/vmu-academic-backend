<?php

use App\Core\Enums\MajorDegreeEnum;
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
        Schema::create('majors', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_active')->default(true);
            $table->foreignId('department_id')->nullable()->constrained('departments')->nullOnDelete();
            $table->foreignId('advisor_teacher_id')->nullable()->constrained('teachers')->nullOnDelete();
            $table->string('code')->unique();
            $table->string('name');
            $table->enum('degree_level', MajorDegreeEnum::values())
                ->default(MajorDegreeEnum::UNDERGRADUATE->value)
                ->comment('UNDERGRADUATE: dai hoc; GRADUATE: thac si; DOCTORATE: tien si');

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
        Schema::dropIfExists('majors');
    }
};
