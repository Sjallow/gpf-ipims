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
        Schema::create('event_permits', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->unique();
            $table->string('applicant_name');
            $table->string('organization')->nullable();
            $table->string('telephone');
            $table->string('email')->nullable();
            $table->string('event_name');
            $table->string('event_type');
            $table->dateTime('starts_at');
            $table->dateTime('ends_at');
            $table->string('venue');
            $table->text('address');
            $table->unsignedInteger('expected_attendees')->nullable();
            $table->text('event_description');
            $table->text('public_safety_plan')->nullable();
            $table->text('special_requirements')->nullable();
            $table->boolean('piu_deployment_requested')->default(false);
            $table->text('piu_deployment_notes')->nullable();
            $table->string('status')->default('submitted')->index();
            $table->text('commissioner_notes')->nullable();
            $table->text('aig_notes')->nullable();
            $table->text('decision_reason')->nullable();
            $table->string('permit_number')->nullable()->unique();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('event_permits');
    }
};
