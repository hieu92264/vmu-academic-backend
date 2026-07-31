<?php

use App\Core\Enums\ProgramVersionStatusEnum;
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
        Schema::create('program_versions', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_active')->default(true);
            $table->foreignId('program_id')->constrained('programs')->restrictOnDelete();
            $table->string('version_code');
            $table->foreignId('effective_from_intake_id')->constrained('intakes')->restrictOnDelete();
            $table->foreignId('effective_to_intake_id')->nullable()->constrained('intakes')->restrictOnDelete();
            $table->integer('required_credits');
            $table->unsignedTinyInteger('standard_terms');
            $table->unsignedTinyInteger('maximum_terms')->nullable();
            $table->enum('status', ProgramVersionStatusEnum::values())
                ->default(ProgramVersionStatusEnum::DRAFT->value)
                ->comment('draft: dang soan thao; published: da cong bo/ap dung; archived: ngung ap dung cho khoa moi');
            $table->dateTime('published_at')->nullable();
            $table->string('notes')->nullable();

            $table->string('user_name_created')->nullable();
            $table->string('user_name_updated')->nullable();
            $table->timestamps();

            $table->unique(['program_id', 'version_code']);
            $table->index(['program_id', 'status'], 'program_versions_program_status_idx');
            $table->index(['effective_from_intake_id', 'effective_to_intake_id'], 'program_versions_intake_range_idx');
        });

        DB::statement('ALTER TABLE program_versions ADD CONSTRAINT program_versions_required_credits_check CHECK (required_credits > 0)');
        DB::statement('ALTER TABLE program_versions ADD CONSTRAINT program_versions_terms_check CHECK (standard_terms > 0 AND (maximum_terms IS NULL OR maximum_terms >= standard_terms))');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('program_versions');
    }
};
