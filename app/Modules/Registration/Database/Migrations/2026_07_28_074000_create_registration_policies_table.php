<?php

use App\Core\Enums\ProgramTypeEnum;
use App\Core\Enums\TermTypeEnum;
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
        Schema::create('registration_policies', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_active')->default(true);
            $table->enum('term_type', TermTypeEnum::values())
                ->default(TermTypeEnum::MAIN->value)
                ->comment('main: hoc ky chinh; summer: hoc ky he/phu');
            $table->enum('program_type', array_merge(['ALL'], ProgramTypeEnum::values()))
                ->default('ALL')
                ->comment('ALL: ap dung chung; STANDARD: tieu chuan; ADVANCED: tien tien; HIGH_QUALITY: nang cao/chat luong cao; SELECTED_CLASS: lop chon; TRANSFER: lien thong; WORK_STUDY: vua lam vua hoc; SECOND_DEGREE: van bang hai; INTERNATIONAL: quoc te; DISTANCE: tu xa');
            $table->integer('min_credits')->nullable();
            $table->integer('warning_min_credits')->nullable();
            $table->integer('max_credits')->nullable();
            $table->integer('dual_program_max_credits')->nullable();
            $table->boolean('allow_ahead_of_plan')->default(false);
            $table->boolean('allow_first_term_self_registration')->default(false);
            $table->string('notes')->nullable();

            $table->string('user_name_created')->nullable();
            $table->string('user_name_updated')->nullable();
            $table->timestamps();

            $table->unique(['term_type', 'program_type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registration_policies');
    }
};
