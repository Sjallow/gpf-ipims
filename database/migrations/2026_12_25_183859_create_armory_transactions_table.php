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
        Schema::create('armory_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('armory_item_id')->constrained()->cascadeOnDelete();
            $table->foreignId('personnel_profile_id')->nullable()->constrained()->nullOnDelete();
            $table->string('type', 20);
            $table->dateTime('transaction_at');
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['transaction_at', 'type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('armory_transactions');
    }
};
