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
        Schema::create('medic_patients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('personnel_profile_id')->nullable()->constrained()->nullOnDelete();
            $table->string('patient_number')->unique();
            $table->string('name');
            $table->date('date_of_birth')->nullable();
            $table->string('sex', 20)->nullable();
            $table->string('telephone', 30)->nullable();
            $table->text('address')->nullable();
            $table->text('allergies')->nullable();
            $table->text('medical_notes')->nullable();
            $table->string('status', 20)->default('active');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medic_patients');
    }
};
