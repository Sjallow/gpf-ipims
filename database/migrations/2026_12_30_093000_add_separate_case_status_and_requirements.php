<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cases', function (Blueprint $table) {
            $table->string('administrative_status')->nullable()->after('status');
            $table->string('final_disposition')->nullable()->after('administrative_status');
            $table->timestamp('status_reconciled_at')->nullable();
            $table->index(['administrative_status', 'final_disposition']);
        });

        Schema::create('case_status_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('case_id')->constrained('cases')->cascadeOnDelete();
            $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('from_administrative_status')->nullable();
            $table->string('to_administrative_status')->nullable();
            $table->string('from_workflow_status')->nullable();
            $table->string('to_workflow_status')->nullable();
            $table->string('from_supervisor_status')->nullable();
            $table->string('to_supervisor_status')->nullable();
            $table->string('from_oic_status')->nullable();
            $table->string('to_oic_status')->nullable();
            $table->string('from_final_disposition')->nullable();
            $table->string('to_final_disposition')->nullable();
            $table->text('reason')->nullable();
            $table->timestamp('changed_at');
            $table->timestamps();
            $table->index(['case_id', 'changed_at']);
        });

        Schema::create('case_file_requirements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('case_id')->constrained('cases')->cascadeOnDelete();
            $table->string('component_key');
            $table->string('status');
            $table->text('notes')->nullable();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->unique(['case_id', 'component_key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('case_file_requirements');
        Schema::dropIfExists('case_status_history');
        Schema::table('cases', function (Blueprint $table) {
            $table->dropIndex(['administrative_status', 'final_disposition']);
            $table->dropColumn([
                'administrative_status',
                'final_disposition',
                'status_reconciled_at',
            ]);
        });
    }
};
