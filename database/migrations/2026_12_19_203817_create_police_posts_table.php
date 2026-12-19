<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('police_posts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('police_station_id')
                ->constrained('police_stations')
                ->restrictOnDelete();

            $table->string('name', 150);
            $table->string('code', 30);
            $table->string('address')->nullable();
            $table->text('description')->nullable();

            $table->string('status', 20)->default('active')->index();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('updated_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->unique(['police_station_id', 'name']);
            $table->unique(['police_station_id', 'code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('police_posts');
    }
};
