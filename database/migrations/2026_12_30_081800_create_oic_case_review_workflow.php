<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cases', function (Blueprint $table) {
            $table->text('investigation_report')->nullable()->after('investigation_findings');
            $table->string('oic_status')->default('not_submitted')->after('supervisor_status');
            $table->timestamp('oic_submitted_at')->nullable();
            $table->timestamp('oic_approved_at')->nullable();
            $table->string('next_authority')->nullable();
            $table->timestamp('next_authority_at')->nullable();
            $table->index(['oic_status', 'next_authority']);
        });

        Schema::create('case_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('case_id')->constrained('cases')->cascadeOnDelete();
            $table->foreignId('submitted_by')->constrained('users')->restrictOnDelete();
            $table->string('submission_reference')->unique();
            $table->string('status')->default('submitted');
            $table->timestamp('submitted_at');
            $table->json('case_file');
            $table->json('case_file_hash');
            $table->text('investigation_report');
            $table->timestamps();
            $table->index(['case_id', 'submitted_at']);
        });

        Schema::create('oic_decisions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('case_submission_id')->constrained('case_submissions')->restrictOnDelete();
            $table->foreignId('case_id')->constrained('cases')->cascadeOnDelete();
            $table->foreignId('reviewing_officer_id')->constrained('users')->restrictOnDelete();
            $table->string('decision');
            $table->text('comments');
            $table->string('next_authority')->nullable();
            $table->timestamp('decided_at');
            $table->timestamps();
            $table->index(['case_id', 'decided_at']);
            $table->index(['case_submission_id', 'decision']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('oic_decisions');
        Schema::dropIfExists('case_submissions');
        Schema::table('cases', function (Blueprint $table) {
            $table->dropIndex(['oic_status', 'next_authority']);
            $table->dropColumn([
                'investigation_report',
                'oic_status',
                'oic_submitted_at',
                'oic_approved_at',
                'next_authority',
                'next_authority_at',
            ]);
        });
    }
};
