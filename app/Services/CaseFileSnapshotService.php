<?php

namespace App\Services;

use App\Models\PoliceCase;
use Illuminate\Support\Facades\DB;

class CaseFileSnapshotService
{
    public function create(PoliceCase $case, string $investigationReport): array
    {
        $case->load([
            'region',
            'policeStation',
            'registeredBy',
            'persons',
            'statements.person',
            'statements.recordingOfficer',
            'statements.policeStation',
            'evidences.registeredBy',
            'investigations.assignedBy',
        ]);

        $diary = DB::table('investigation_activities')
            ->where('case_id', $case->id)
            ->orderBy('activity_at')
            ->get()
            ->map(fn (object $activity) => (array) $activity)
            ->all();

        return [
            'generated_at' => now()->toIso8601String(),
            'case_registration' => $case->getAttributes(),
            'complaint' => [
                'complaintant' => $case->complaintant,
                'victim' => $case->victim,
                'incident_location' => $case->incident_location,
                'initial_statement' => $case->initial_statement,
                'reporting_officer' => $case->reporting_officer,
                'date_reported' => optional($case->date_reported)->toDateString(),
            ],
            'case_persons' => $case->persons->map(fn ($person) => $person->getAttributes())->all(),
            'suspect_information' => $case->suspect,
            'statements' => $case->statements->map(fn ($statement) => [
                ...$statement->getAttributes(),
                'person' => $statement->person?->getAttributes(),
                'recording_officer' => $statement->recordingOfficer?->getAttributes(),
                'police_station' => $statement->policeStation?->getAttributes(),
            ])->all(),
            'evidence_records' => $case->evidences->map(fn ($evidence) => $evidence->getAttributes())->all(),
            'investigation_diary' => $diary,
            'investigation_activities' => $case->investigations->map(fn ($investigation) => $investigation->getAttributes())->all(),
            'investigation_report' => $investigationReport,
            'investigation_findings' => $case->investigation_findings,
            'outstanding_tasks' => $case->outstanding_tasks,
            'investigations' => $case->investigations->map(fn ($investigation) => $investigation->getAttributes())->all(),
        ];
    }
}
