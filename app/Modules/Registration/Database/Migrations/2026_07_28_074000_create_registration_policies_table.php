<?php

use App\Core\Enums\ProgramTypeEnum;
use App\Core\Enums\RegistrationPolicyStatusEnum;
use App\Core\Enums\TermTypeEnum;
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
        Schema::create('registration_policies', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_active')->default(true);
            $table->foreignId('term_id')->nullable();
            $table->enum('term_type', TermTypeEnum::values())
                ->default(TermTypeEnum::MAIN->value)
                ->comment('main: hoc ky chinh; summer: hoc ky he/phu');
            $table->enum('program_type', array_merge(['ALL'], ProgramTypeEnum::values()))
                ->default('ALL')
                ->comment('ALL: ap dung chung; STANDARD: tieu chuan; ADVANCED: tien tien; HIGH_QUALITY: nang cao/chat luong cao; SELECTED_CLASS: lop chon; TRANSFER: lien thong; WORK_STUDY: vua lam vua hoc; SECOND_DEGREE: van bang hai; INTERNATIONAL: quoc te; DISTANCE: tu xa');
            $table->date('effective_from')->nullable();
            $table->date('effective_to')->nullable();
            $table->enum('status', RegistrationPolicyStatusEnum::values())
                ->default(RegistrationPolicyStatusEnum::DRAFT->value)
                ->comment('draft: dang soan thao; published: cong bo/ap dung; archived: ngung ap dung, giu lich su');
            $table->unsignedBigInteger('published_term_scope_id')
                ->nullable()
                ->storedAs("CASE WHEN status = 'published' AND term_id IS NOT NULL THEN term_id ELSE NULL END");
            $table->string('published_term_program_type', 32)
                ->nullable()
                ->storedAs("CASE WHEN status = 'published' AND term_id IS NOT NULL THEN program_type ELSE NULL END");
            $table->string('published_range_term_type', 32)
                ->nullable()
                ->storedAs("CASE WHEN status = 'published' AND term_id IS NULL THEN term_type ELSE NULL END");
            $table->string('published_range_program_type', 32)
                ->nullable()
                ->storedAs("CASE WHEN status = 'published' AND term_id IS NULL THEN program_type ELSE NULL END");
            $table->date('published_range_from')
                ->nullable()
                ->storedAs("CASE WHEN status = 'published' AND term_id IS NULL THEN COALESCE(effective_from, '1000-01-01') ELSE NULL END");
            $table->date('published_range_to')
                ->nullable()
                ->storedAs("CASE WHEN status = 'published' AND term_id IS NULL THEN COALESCE(effective_to, '9999-12-31') ELSE NULL END");
            $table->integer('min_credits')->nullable();
            $table->integer('warning_min_credits')->nullable();
            $table->integer('final_year_min_credits')->nullable();
            $table->integer('max_credits')->nullable();
            $table->integer('dual_program_max_credits')->nullable();
            $table->integer('maximum_retake_credits')->nullable();
            $table->boolean('allow_ahead_of_plan')->default(false);
            $table->boolean('allow_first_term_self_registration')->default(false);
            $table->boolean('block_when_tuition_debt')->default(false);
            $table->boolean('allow_schedule_conflict')->default(false);
            $table->boolean('allow_override_by_staff')->default(false);
            $table->string('notes')->nullable();

            $table->string('user_name_created')->nullable();
            $table->string('user_name_updated')->nullable();
            $table->timestamps();

            $table->index(['term_id', 'term_type', 'program_type', 'status'], 'registration_policies_term_scope_idx');
            $table->index(['term_type', 'program_type', 'effective_from', 'effective_to'], 'registration_policies_effective_idx');
            $table->index(['status', 'effective_from'], 'registration_policies_status_effective_idx');
            $table->unique(['published_term_scope_id', 'published_term_program_type'], 'registration_policies_published_term_unique');
            $table->unique([
                'published_range_term_type',
                'published_range_program_type',
                'published_range_from',
                'published_range_to',
            ], 'registration_policies_published_range_unique');
            $table->foreign(['term_id', 'term_type'], 'registration_policies_term_type_fk')
                ->references(['id', 'term_type'])
                ->on('terms')
                ->restrictOnDelete();
        });

        DB::statement('ALTER TABLE registration_policies ADD CONSTRAINT registration_policies_effective_range_check CHECK (effective_to IS NULL OR effective_from IS NULL OR effective_from <= effective_to)');
        DB::statement('ALTER TABLE registration_policies ADD CONSTRAINT registration_policies_credit_limits_check CHECK ((min_credits IS NULL OR min_credits >= 0) AND (warning_min_credits IS NULL OR warning_min_credits >= 0) AND (final_year_min_credits IS NULL OR final_year_min_credits >= 0) AND (max_credits IS NULL OR max_credits >= 0) AND (dual_program_max_credits IS NULL OR dual_program_max_credits >= 0) AND (maximum_retake_credits IS NULL OR maximum_retake_credits >= 0) AND (min_credits IS NULL OR max_credits IS NULL OR min_credits <= max_credits) AND (warning_min_credits IS NULL OR max_credits IS NULL OR warning_min_credits <= max_credits) AND (final_year_min_credits IS NULL OR max_credits IS NULL OR final_year_min_credits <= max_credits))');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registration_policies');
    }
};
