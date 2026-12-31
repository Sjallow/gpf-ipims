<?php

namespace App\Services;

use App\Models\PoliceCase;
use Illuminate\Support\Facades\DB;

class CaseStatusService
{
    public function conclude(
        PoliceCase $case,
        int $changedBy,
        string $reason,
    ): PoliceCase {
        abort_unless(
            $case->workflow_status === 'approved_and_forwarded'
                && $case->oic_status === 'approved',
            422,
            'A final disposition requires an OIC-approved and forwarded case.',
        );

        return DB::transaction(function () use ($case, $changedBy, $reason): PoliceCase {
            $from = $this->snapshot($case);
            $case->update([
                'status' => 'concluded',
                'administrative_status' => 'closed',
                'final_disposition' => 'concluded',
                'concluded_at' => now(),
                'workflow_status' => 'approved_and_forwarded',
            ]);
            $this->history($case, $from, $changedBy, $reason);

            return $case->fresh();
        });
    }

    public function oicDecision(
        PoliceCase $case,
        string $decision,
        ?string $nextAuthority,
        int $changedBy,
        string $reason,
    ): PoliceCase {
        abort_unless(
            $case->workflow_status === 'pending_oic_review'
                && $case->oic_status === 'submitted',
            422,
            'OIC status transitions require a submitted case awaiting review.',
        );

        return DB::transaction(function () use ($case, $decision, $changedBy, $reason): PoliceCase {
            $from = $this->snapshot($case);
            $workflow = match ($decision) {
                'approve_forward' => 'awaiting_cid_supervisory_review',
                'return_investigation' => 'returned_for_further_investigation',
                'request_additional_statements' => 'additional_statements',
                'request_additional_evidence' => 'additional_evidence',
                'request_corrections' => 'corrections_required',
            };
            $oic = match ($decision) {
                'approve_forward' => 'approved',
                'return_investigation' => 'returned',
                'request_additional_statements' => 'additional_statements',
                'request_additional_evidence' => 'additional_evidence',
                'request_corrections' => 'corrections_required',
            };
            $case->update([
                'status' => $decision === 'approve_forward' ? 'oic_approved_forwarded' : 'under_investigation',
                'administrative_status' => 'active',
                'workflow_status' => $workflow,
                'oic_status' => $oic,
                'cid_supervisory_status' => $decision === 'approve_forward' ? 'awaiting_review' : $case->cid_supervisory_status,
                'oic_approved_at' => $decision === 'approve_forward' ? now() : null,
                'next_authority' => $decision === 'approve_forward' ? 'cid_supervisory' : null,
                'next_authority_at' => $decision === 'approve_forward' ? now() : null,
            ]);
            $this->history($case, $from, $changedBy, $reason);

            return $case->fresh();
        });
    }

    private function snapshot(PoliceCase $case): array
    {
        return [
            'administrative_status' => $case->administrative_status,
            'workflow_status' => $case->workflow_status,
            'supervisor_status' => $case->supervisor_status,
            'oic_status' => $case->oic_status,
            'final_disposition' => $case->final_disposition,
        ];
    }

    private function history(
        PoliceCase $case,
        array $from,
        int $changedBy,
        string $reason,
    ): void {
        DB::table('case_status_history')->insert([
            'case_id' => $case->id,
            'changed_by' => $changedBy,
            'from_administrative_status' => $from['administrative_status'],
            'to_administrative_status' => $case->administrative_status,
            'from_workflow_status' => $from['workflow_status'],
            'to_workflow_status' => $case->workflow_status,
            'from_supervisor_status' => $from['supervisor_status'],
            'to_supervisor_status' => $case->supervisor_status,
            'from_oic_status' => $from['oic_status'],
            'to_oic_status' => $case->oic_status,
            'from_final_disposition' => $from['final_disposition'],
            'to_final_disposition' => $case->final_disposition,
            'reason' => $reason,
            'changed_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
