<?php

use App\Core\Enums\CourseRequestStatusEnum;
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
        Schema::create('drop_course_requests', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_active')->default(true);
            $table->foreignId('enrollment_id')->nullable()->constrained('enrollments')->nullOnDelete();
            $table->enum('status', CourseRequestStatusEnum::values())
                ->default(CourseRequestStatusEnum::PENDING->value)
                ->comment('pending: dang cho xu ly; approved: da duyet; rejected: da tu choi; cancelled: sinh vien da huy yeu cau');
            $table->dateTime('submitted_at')->nullable();
            $table->dateTime('cancelled_at')->nullable();
            $table->dateTime('processed_at')->nullable();
            $table->foreignId('processed_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('reason')->nullable();
            $table->text('rejected_reason')->nullable();

            $table->string('user_name_created')->nullable();
            $table->string('user_name_updated')->nullable();
            $table->timestamps();

            $table->index(['enrollment_id', 'status']);
            $table->index(['status', 'submitted_at'], 'drop_course_requests_status_submitted_idx');
            $table->index(['processed_by_user_id', 'status'], 'drop_course_requests_processor_status_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('drop_course_requests');
    }
};
