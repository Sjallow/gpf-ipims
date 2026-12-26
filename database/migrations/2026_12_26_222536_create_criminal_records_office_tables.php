<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('character_certificate_applications', function (Blueprint $table) {
            $table->id();
            $table->string('reference_number')->unique();
            $table->string('full_name');
            $table->date('date_of_birth');
            $table->string('place_of_birth')->nullable();
            $table->string('nationality');
            $table->string('national_id')->nullable();
            $table->string('phone');
            $table->string('email')->nullable();
            $table->text('address');
            $table->string('purpose');
            $table->text('notes')->nullable();
            $table->string('status')->default('submitted');
            $table->text('processing_notes')->nullable();
            $table->foreignId('processed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('issued_at')->nullable();
            $table->foreignId('issued_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('gpf_letters', function (Blueprint $table) {
            $table->id();
            $table->string('reference_number')->unique();
            $table->string('recipient');
            $table->string('subject');
            $table->date('letter_date');
            $table->text('body');
            $table->string('prepared_by')->nullable();
            $table->string('signed_by')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gpf_letters');
        Schema::dropIfExists('character_certificate_applications');
    }
};
