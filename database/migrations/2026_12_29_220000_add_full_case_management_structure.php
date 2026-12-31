<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cases', function (Blueprint $table) {
            $table->date('date_reported')->nullable()->after('case_number');
            $table->foreignId('police_station_id')->nullable()->after('region_id')->constrained('police_stations')->nullOnDelete();
            $table->string('offence_nature')->nullable()->after('category');
            $table->json('complaintant')->nullable();
            $table->json('victim')->nullable();
            $table->json('suspect')->nullable();
            $table->text('incident_location')->nullable();
            $table->text('initial_statement')->nullable();
            $table->string('reporting_officer')->nullable();
            $table->string('assigned_investigator')->nullable();
            $table->json('investigation_team')->nullable();
            $table->text('investigation_findings')->nullable();
            $table->text('outstanding_tasks')->nullable();
            $table->string('supervisor_status')->default('pending');
            $table->timestamp('forwarded_for_prosecution_at')->nullable();
            $table->timestamp('concluded_at')->nullable();
            $table->date('investigation_due_at')->nullable();
            $table->index(['status', 'supervisor_status', 'created_at']);
        });

        Schema::create('investigation_activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('case_id')->constrained('cases')->cascadeOnDelete();
            $table->string('activity_type');
            $table->dateTime('activity_at');
            $table->text('details');
            $table->string('officer')->nullable();
            $table->string('status')->default('completed');
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['case_id', 'activity_type', 'activity_at']);
        });

        Schema::create('prosecution_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('case_id')->unique()->constrained('cases')->cascadeOnDelete();
            $table->string('prosecutor_information')->nullable();
            $table->date('date_forwarded')->nullable();
            $table->string('court_name')->nullable();
            $table->string('court_case_number')->nullable();
            $table->json('hearing_dates')->nullable();
            $table->json('court_decisions')->nullable();
            $table->text('final_outcome')->nullable();
            $table->string('status')->default('forwarded');
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('evidence_custody_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('evidence_id')->constrained('evidences')->cascadeOnDelete();
            $table->dateTime('handled_at');
            $table->string('from_person')->nullable();
            $table->string('to_person');
            $table->string('location');
            $table->text('remarks')->nullable();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['evidence_id', 'handled_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evidence_custody_events');
        Schema::dropIfExists('prosecution_records');
        Schema::dropIfExists('investigation_activities');
        Schema::table('cases', function (Blueprint $table) {
            $table->dropIndex(['status', 'supervisor_status', 'created_at']);
            $table->dropConstrainedForeignId('police_station_id');
            $table->dropColumn([
                'date_reported', 'offence_nature', 'complaintant', 'victim', 'suspect',
                'incident_location', 'initial_statement', 'reporting_officer',
                'assigned_investigator', 'investigation_team', 'investigation_findings',
                'outstanding_tasks', 'supervisor_status', 'forwarded_for_prosecution_at',
                'concluded_at', 'investigation_due_at',
            ]);
        });
    }
};
