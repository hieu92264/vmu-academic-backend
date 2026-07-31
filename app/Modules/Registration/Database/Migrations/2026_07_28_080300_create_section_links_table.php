<?php

use App\Core\Enums\SectionLinkTypeEnum;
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
        Schema::create('section_links', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_active')->default(true);
            $table->foreignId('parent_section_id')->constrained('class_sections')->restrictOnDelete();
            $table->foreignId('child_section_id')->constrained('class_sections')->restrictOnDelete();
            $table->enum('link_type', SectionLinkTypeEnum::values())
                ->default(SectionLinkTypeEnum::REQUIRED->value)
                ->comment('required: bat buoc dang ky kem; optional: tuy chon; alternative: chon mot trong cac nhom lien ket');

            $table->string('user_name_created')->nullable();
            $table->string('user_name_updated')->nullable();
            $table->timestamps();

            $table->unique(['parent_section_id', 'child_section_id', 'link_type'], 'section_links_unique');
            $table->index(['child_section_id', 'link_type'], 'section_links_child_type_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('section_links');
    }
};
