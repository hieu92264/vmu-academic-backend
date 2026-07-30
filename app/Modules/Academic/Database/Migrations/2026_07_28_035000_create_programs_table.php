<?php

use App\Core\Enums\ProgramTypeEnum;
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
        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_active')->default(true);
            $table->foreignId('specialization_id')->nullable()->constrained('specializations')->nullOnDelete();
            $table->string('code')->unique();
            $table->string('name');
            $table->enum('program_type', ProgramTypeEnum::values())
                ->default(ProgramTypeEnum::STANDARD->value)
                ->comment('STANDARD: tieu chuan; ADVANCED: tien tien; HIGH_QUALITY: nang cao/chat luong cao; SELECTED_CLASS: lop chon; TRANSFER: lien thong; WORK_STUDY: vua lam vua hoc; SECOND_DEGREE: van bang hai; INTERNATIONAL: quoc te; DISTANCE: tu xa');
            $table->integer('required_credits');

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
        Schema::dropIfExists('programs');
    }
};
