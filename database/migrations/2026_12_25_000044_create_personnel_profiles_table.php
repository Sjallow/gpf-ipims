<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('personnel_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('service_number')->unique();
            $table->string('rank');
            $table->unsignedSmallInteger('rank_level');
            $table->foreignId('department_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('supervisor_id')->nullable()->constrained('personnel_profiles')->nullOnDelete();
            $table->string('phone')->nullable();
            $table->string('employment_status')->default('active');
            $table->date('appointment_date')->nullable();
            $table->timestamps();

            $table->index(['rank_level', 'employment_status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('personnel_profiles');
    }
};
