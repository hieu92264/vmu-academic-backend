<?php

use App\Core\Enums\RegistrationWindowTypeEnum;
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
        Schema::create('registration_windows', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_active')->default(true);
            $table->foreignId('term_id')->nullable()->constrained('terms')->nullOnDelete();
            $table->string('code')->unique();
            $table->string('name');
            $table->enum('window_type', RegistrationWindowTypeEnum::values())
                ->default(RegistrationWindowTypeEnum::MAIN->value)
                ->comment('Main: dot dang ky chinh thuc; Add More: dot dang ky bo sung; Summer Term: dot dang ky hoc ky he');
            $table->datetime('open_at')->nullable();
            $table->datetime('close_at')->nullable();

            $table->string('user_name_created')->nullable();
            $table->string('user_name_updated')->nullable();
            $table->timestamps();

            $table->index(['term_id', 'window_type', 'open_at', 'close_at'], 'registration_windows_term_type_time_idx');
        });

        DB::statement('ALTER TABLE registration_windows ADD CONSTRAINT registration_windows_open_close_check CHECK (open_at IS NULL OR close_at IS NULL OR open_at <= close_at)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registration_windows');
    }
};
