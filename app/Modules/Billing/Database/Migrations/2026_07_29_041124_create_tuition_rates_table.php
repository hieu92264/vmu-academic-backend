<?php

use App\Core\Enums\CourseTypeEnum;
use App\Core\Enums\TuitionTrainingTypeEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tuition_rates', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_active')->default(true);
            $table->foreignId('term_id')->constrained('terms')->restrictOnDelete();
            $table->enum('course_type', CourseTypeEnum::values())
                ->default(CourseTypeEnum::NORMAL->value)
                ->comment('Loai hoc phan de tinh don gia tin chi');
            $table->enum('training_type', TuitionTrainingTypeEnum::values())
                ->default(TuitionTrainingTypeEnum::STANDARD->value)
                ->comment('STANDARD: dai tra; INTERNATIONAL: quoc te; ADVANCED/HIGH_QUALITY: nang cao/chat luong cao; SECOND_DEGREE: van bang 2; WORK_STUDY: vua lam vua hoc; TRANSFER: lien thong; DISTANCE: tu xa');
            $table->decimal('price_per_credit', 12, 2);
            $table->date('effective_from')->nullable();

            $table->string('user_name_created')->nullable();
            $table->string('user_name_updated')->nullable();
            $table->timestamps();

            $table->unique(['term_id', 'course_type', 'training_type']);
        });

        DB::statement('ALTER TABLE tuition_rates ADD CONSTRAINT tuition_rates_price_per_credit_check CHECK (price_per_credit >= 0)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tuition_rates');
    }
};
