<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('gpf_letters');
    }

    public function down(): void
    {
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
};
