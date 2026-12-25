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
        Schema::create('personnel_postings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('personnel_profile_id')->constrained()->cascadeOnDelete();
            $table->string('movement_type', 20);
            $table->foreignId('from_police_station_id')->nullable()->constrained('police_stations')->nullOnDelete();
            $table->foreignId('from_police_post_id')->nullable()->constrained('police_posts')->nullOnDelete();
            $table->foreignId('to_police_station_id')->nullable()->constrained('police_stations')->nullOnDelete();
            $table->foreignId('to_police_post_id')->nullable()->constrained('police_posts')->nullOnDelete();
            $table->date('effective_date');
            $table->string('status', 20)->default('pending');
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['movement_type', 'status', 'effective_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personnel_postings');
    }
};
