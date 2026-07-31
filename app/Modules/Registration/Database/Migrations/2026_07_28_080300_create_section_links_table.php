<?php

use App\Core\Enums\SectionLinkTypeEnum;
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
        Schema::create('section_links', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_active')->default(true);
            $table->foreignId('parent_section_id')->constrained('class_sections')->restrictOnDelete();
            $table->foreignId('child_section_id')->constrained('class_sections')->restrictOnDelete();
            $table->enum('link_type', SectionLinkTypeEnum::values())
                ->default(SectionLinkTypeEnum::REQUIRED->value)
                ->comment('required: bat buoc dang ky kem; optional: tuy chon; alternative: chon mot trong cac nhom lien ket');
            $table->string('group_code')->nullable();

            $table->string('user_name_created')->nullable();
            $table->string('user_name_updated')->nullable();
            $table->timestamps();

            $table->unique(['parent_section_id', 'child_section_id', 'link_type'], 'section_links_unique');
            $table->index(['child_section_id', 'link_type'], 'section_links_child_type_idx');
            $table->index(['parent_section_id', 'link_type', 'group_code'], 'section_links_parent_type_group_idx');
        });

        DB::statement('ALTER TABLE section_links ADD CONSTRAINT section_links_not_self_check CHECK (parent_section_id <> child_section_id)');
        DB::statement("ALTER TABLE section_links ADD CONSTRAINT section_links_group_type_check CHECK ((link_type = 'alternative' AND group_code IS NOT NULL) OR (link_type <> 'alternative' AND group_code IS NULL))");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('section_links');
    }
};
