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
        Schema::create('personnel_promotions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('personnel_profile_id')->constrained()->cascadeOnDelete();
            $table->string('from_rank');
            $table->unsignedSmallInteger('from_rank_level');
            $table->string('to_rank');
            $table->unsignedSmallInteger('to_rank_level');
            $table->date('due_date');
            $table->date('effective_date')->nullable();
            $table->string('status', 20)->default('due');
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['status', 'due_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personnel_promotions');
    }
};
