<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('police_stations', function (Blueprint $table) {
            $table->id();

            // Organisational relationship
            $table->foreignId('division_id')
                ->constrained('divisions')
                ->restrictOnDelete();

            // Station information
            $table->string('name', 150);
            $table->string('code', 30);
            $table->string('address')->nullable();
            $table->string('telephone', 30)->nullable();
            $table->string('email')->nullable();
            $table->text('description')->nullable();

            // Record status
            $table->string('status', 20)->default('active')->index();

            // Record attribution
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('updated_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            // Unique station name and code within each division
            $table->unique(['division_id', 'name']);
            $table->unique(['division_id', 'code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('police_stations');
    }
};
