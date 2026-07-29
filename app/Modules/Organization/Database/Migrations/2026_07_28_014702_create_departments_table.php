<?php

use App\Core\Enums\DepartmentEnum;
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

//        bigint id PK
//        string code UK
//        string name
//        string type
//        bigint parent_id FK
//        string status
        Schema::create('departments', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_active')->default(true);
            $table->string('code')->unique();
            $table->string('name');
            $table->foreignId('parent_id')->nullable()->constrained('departments')->nullOnDelete();
            $table->enum('type', DepartmentEnum::values())
                ->comment('university: truong/dai hoc; faculty: khoa/vien; office: phong ban; center: trung tam; division: bo mon');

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
        Schema::dropIfExists('departments');
    }
};
