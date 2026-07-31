<?php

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
        Schema::create('billing_items', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_active')->default(true);
            $table->foreignId('student_bill_id')->constrained('student_bills')->restrictOnDelete();
            $table->foreignId('enrollment_id')->constrained('enrollments')->restrictOnDelete();
            $table->decimal('billed_credits', 8, 2)->default(0);
            $table->decimal('price_per_credit', 14, 2)->default(0);
            $table->decimal('amount', 14, 2)->default(0);

            $table->string('user_name_created')->nullable();
            $table->string('user_name_updated')->nullable();
            $table->timestamps();

            $table->unique(['student_bill_id', 'enrollment_id']);
            $table->index(['enrollment_id', 'student_bill_id'], 'billing_items_enrollment_bill_idx');
        });

        DB::statement('ALTER TABLE billing_items ADD CONSTRAINT billing_items_amounts_check CHECK (billed_credits >= 0 AND price_per_credit >= 0 AND amount >= 0)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('billing_items');
    }
};
