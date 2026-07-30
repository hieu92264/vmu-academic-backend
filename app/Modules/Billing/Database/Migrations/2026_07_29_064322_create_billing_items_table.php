<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('billing_items', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_active')->default(true);
            $table->foreignId('student_bill_id')->nullable()->constrained('student_bills')->nullOnDelete();
            $table->foreignId('enrollment_id')->nullable()->constrained('enrollments')->nullOnDelete();
            $table->decimal('billed_credits')->nullable();
            $table->decimal('price_per_credit')->nullable();
            $table->decimal('amount')->nullable();

            $table->string('user_name_created')->nullable();
            $table->string('user_name_updated')->nullable();
            $table->timestamps();

            $table->unique(['student_bill_id', 'enrollment_id']);
            $table->index(['enrollment_id', 'student_bill_id'], 'billing_items_enrollment_bill_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('billing_items');
    }
};
