<?php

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
        Schema::create('intakes', function (Blueprint $table) { // khoa tuyen sinh
            $table->id();
            $table->boolean('is_active')->default(true);
            $table->string('code')->unique();
            $table->integer('start_year'); // nam tuyen sinh
            $table->integer('expected_end_year')->nullable(); // nam ket thuc du kien
            $table->integer('max_terms'); //so hoc ky toi da duoc phep hoc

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
        Schema::dropIfExists('intakes');
    }
};
