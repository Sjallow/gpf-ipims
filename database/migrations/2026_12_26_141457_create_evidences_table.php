<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evidences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('case_id')->constrained('cases')->cascadeOnDelete();
            $table->string('exhibit_number')->unique();
            $table->string('name');
            $table->string('evidence_type');
            $table->text('description')->nullable();
            $table->dateTime('collected_at')->nullable();
            $table->string('collection_location')->nullable();
            $table->string('collected_by')->nullable();
            $table->string('condition')->nullable();
            $table->string('storage_location')->nullable();
            $table->string('status')->default('registered');
            $table->json('attachments')->nullable();
            $table->foreignId('registered_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['case_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evidences');
    }
};
