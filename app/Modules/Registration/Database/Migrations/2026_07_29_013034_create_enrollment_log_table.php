<?php

use App\Core\Enums\EnrollmentActionEnum;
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
        Schema::create('enrollment_log', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_active')->default(true);
            $table->foreignId('enrollment_id')->nullable()->constrained('enrollments')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('action', EnrollmentActionEnum::values())
                ->default(EnrollmentActionEnum::REGISTER->value)
                ->comment('REGISTER: dang ky; UPDATE: cap nhat; WITHDRAW_REQUEST: yeu cau rut hoc phan; WITHDRAW_APPROVE: duyet rut hoc phan; CANCEL: huy dang ky; SYSTEM_LOCK: he thong khoa; IMPORT: nhap du lieu');

            $table->string('user_name_created')->nullable();
            $table->string('user_name_updated')->nullable();
            $table->timestamps();

            $table->index(['enrollment_id', 'created_at'], 'enrollment_log_enrollment_created_idx');
            $table->index(['user_id', 'created_at'], 'enrollment_log_user_created_idx');
            $table->index(['action', 'created_at'], 'enrollment_log_action_created_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('enrollment_log');
    }
};
