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
        Schema::create('traffic_fines', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->unique();
            $table->foreignId('traffic_law_id')->nullable()->constrained()->nullOnDelete();
            $table->string('offender_name');
            $table->string('driving_license_number')->nullable();
            $table->string('vehicle_registration');
            $table->string('offence');
            $table->text('notes')->nullable();
            $table->string('location');
            $table->decimal('amount', 12, 2);
            $table->string('status')->default('unpaid');
            $table->dateTime('issued_at');
            $table->foreignId('issued_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('traffic_fines');
    }
};
