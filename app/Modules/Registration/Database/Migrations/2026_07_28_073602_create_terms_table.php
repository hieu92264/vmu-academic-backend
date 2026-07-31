<?php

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
        Schema::create('terms', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_active')->default(true);
            $table->string('academic_year');
            $table->integer('term_number');
            $table->enum('term_type', TermTypeEnum::values())
                ->default(TermTypeEnum::MAIN->value)
                ->comment('main: hoc ky chinh; summer: hoc ky he/phu');
            $table->date('start_date');
            $table->date('end_date');

            $table->string('user_name_created')->nullable();
            $table->string('user_name_updated')->nullable();
            $table->timestamps();

            $table->unique(['academic_year', 'term_type', 'term_number']);
            $table->unique(['id', 'term_type'], 'terms_id_type_unique');
        });

        DB::statement('ALTER TABLE terms ADD CONSTRAINT terms_date_range_check CHECK (start_date <= end_date)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('terms');
    }
};
