<?php

namespace App\Http\Controllers;

use App\Models\CaseFileRequirement;
use App\Models\CaseSubmission;
use App\Models\CidSupervisoryAssignment;
use App\Models\CidSupervisoryReview;
use App\Models\OicDecision;
use App\Models\PoliceCase;
use App\Models\User;
use App\Services\AuditService;
use App\Services\CaseFileSnapshotService;
use App\Services\CaseStatusService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class OicReviewController extends Controller
{
    public function updateRequirement(
        Request $request,
        PoliceCase $case,
        AuditService $audit,
    ): RedirectResponse {
        abort_unless($request->user()->hasPermission('cases.case_file_requirements'), 403);
        $validated = $request->validate([
            'component_key' => ['required', 'string', 'max:100'],
            'status' => ['required', 'in:available,missing,incomplete,pending_verification'],
            'notes' => ['nullable', 'string', 'max:3000'],
        ]);
        $requirement = CaseFileRequirement::updateOrCreate(
            ['case_id' => $case->id, 'component_key' => $validated['component_key']],
            [
                'status' => $validated['status'],
                'notes' => $validated['notes'] ?? null,
                'updated_by' => $request->user()->id,
            ],
        );
        $audit->log('case_file_requirement_updated', 'case_file_requirements', $requirement, [], [
            'component_key' => $requirement->component_key,
            'status' => $requirement->status,
            'notes' => $requirement->notes,
        ]);

        return redirect()->route('cid.cases.show', ['case' => $case, 'tab' => 'case-file'])
            ->with('case_file_action', 'Case-file completeness status updated.');
    }

    public function pdf(
        Request $request,
        PoliceCase $case,
        CaseFileSnapshotService $snapshotService,
        AuditService $audit,
    ): Response {
        abort_unless($request->user()->hasPermission('cases.submit_oic'), 403);
        $caseFile = $snapshotService->create($case, $case->investigation_report ?? '');
        $audit->log('case_file_pdf_generated', 'cases', $case, [], [
            'case_id' => $case->id,
            'case_file_hash' => hash('sha256', json_encode($caseFile, JSON_THROW_ON_ERROR)),
        ]);

        $caseFileHash = hash('sha256', json_encode($caseFile, JSON_THROW_ON_ERROR));

        $filename = str_replace(['/', '\\'], '-', $case->case_number);

        return Pdf::loadView('case-file.pdf', compact('case', 'caseFile', 'caseFileHash'))
            ->stream("{$filename}-case-file.pdf");
    }

    private function canAccessOfficialSubmission(User $user, CaseSubmission $submission): bool
    {
        $case = $submission->case;
        $assignments = CidSupervisoryAssignment::where('user_id', $user->id)->where('active', true)->get();
        $scopeAllowed = $assignments->contains(fn ($assignment): bool => match ($assignment->scope_type) {
            'all' => true,
            'station' => (int) $assignment->scope_id === (int) $case->police_station_id,
            'region' => (int) $assignment->scope_id === (int) $case->region_id,
            default => false,
        });
        if (! $scopeAllowed) {
            return false;
        }
        if ($case->cid_official_current_authority_id === $user->id) {
            return $assignments->contains(fn ($assignment): bool => $assignment->designation === $case->cid_official_stage
                && match ($assignment->scope_type) {
                    'all' => true,
                    'station' => (int) $assignment->scope_id === (int) $case->police_station_id,
                    'region' => (int) $assignment->scope_id === (int) $case->region_id,
                    default => false,
                });
        }
        if ($case->cid_official_stage === null
            && $case->cid_official_status === null
            && $case->registered_by === $user->id) {
            return $assignments->contains(fn ($assignment): bool => $assignment->designation === 'registering_officer'
                && match ($assignment->scope_type) {
                    'all' => true,
                    'station' => (int) $assignment->scope_id === (int) $case->police_station_id,
                    'region' => (int) $assignment->scope_id === (int) $case->region_id,
                    default => false,
                });
        }
        if (CidSupervisoryReview::where('case_id', $case->id)
            ->where('workflow_type', 'official')
            ->where('action_type', 'forwarded')
            ->where('reviewing_officer_id', $user->id)
            ->exists()) {
            return true;
        }

        return filled($case->cid_official_outcome)
            || in_array($case->cid_official_status, ['completed', 'disposed'], true);
    }

    public function submissionPdf(
        Request $request,
        CaseSubmission $submission,
        AuditService $audit,
    ): Response {
        abort_unless(
            $request->user()->hasPermission('cases.submit_oic')
                || $request->user()->hasPermission('cases.oic_review')
                || (
                    $submission->workflow_type === 'official'
                    && $request->user()->hasPermission('cid.supervisory.view')
                ),
            403,
        );
        $canAccess = $request->user()->hasRole('superadmin')
            || (
                $request->user()->hasPermission('cases.submit_oic')
                && $submission->submitted_by === $request->user()->id
            )
            || (
                $request->user()->hasPermission('cases.oic_review')
                && $submission->receiving_oic_id === $request->user()->id
            )
            || (
                $submission->workflow_type === 'official'
                && $request->user()->hasPermission('cid.supervisory.view')
                && $this->canAccessOfficialSubmission($request->user(), $submission)
            );
        abort_unless($canAccess, 403);
        $case = $submission->case;
        $caseFile = $submission->case_file;
        $audit->log('submitted_case_file_pdf_generated', 'case_submissions', $submission, [], [
            'submission_reference' => $submission->submission_reference,
        ]);

        $caseFileHash = $submission->case_file_hash['hash'] ?? hash('sha256', json_encode($caseFile, JSON_THROW_ON_ERROR));

        $filename = str_replace(['/', '\\'], '-', $submission->submission_reference);

        return Pdf::loadView('case-file.pdf', compact('case', 'caseFile', 'caseFileHash'))
            ->stream("{$filename}-case-file.pdf");
    }

    public function dashboard(Request $request, AuditService $audit): View
    {
        abort_unless($request->user()->hasPermission('cases.oic_review'), 403);

        $awaiting = CaseSubmission::with(['case', 'submitter', 'receivingOic'])
            ->where('status', 'submitted')
            ->whereHas('case', fn ($query) => $query->where('workflow_status', 'pending_oic_review'))
            ->when(
                ! $request->user()->hasRole('superadmin'),
                fn ($query) => $query->where('receiving_oic_id', $request->user()->id),
            )
            ->latest('submitted_at')
            ->get();

        $audit->log('oic_dashboard_accessed', 'case_submissions', null, [], [
            'submission_ids' => $awaiting->pluck('id')->all(),
        ]);

        return view('oic-review.index', compact('awaiting'));
    }

    public function prepareReport(
        Request $request,
        PoliceCase $case,
        AuditService $audit,
    ): RedirectResponse {
        abort_unless($request->user()->hasPermission('cases.submit_oic'), 403);
        $validated = $request->validate([
            'investigation_report' => ['required', 'string', 'min:50', 'max:100000'],
        ]);

        $case->update([
            'investigation_report' => $validated['investigation_report'],
            'report_prepared_at' => now(),
            'workflow_status' => 'investigation_report_prepared',
            'oic_status' => 'not_submitted',
        ]);
        $audit->log('investigation_report_prepared', 'cases', $case, [], [
            'workflow_status' => 'investigation_report_prepared',
            'report_prepared_at' => $case->report_prepared_at->toIso8601String(),
        ]);

        return redirect()->route('cid.cases.show', ['case' => $case, 'tab' => 'case-file'])
            ->with('case_file_action', 'Investigation report prepared. The case file is ready for preview and OIC submission.');
    }

    public function submit(
        Request $request,
        PoliceCase $case,
        CaseFileSnapshotService $snapshotService,
        AuditService $audit,
    ): RedirectResponse {
        abort_unless($request->user()->hasPermission('cases.submit_oic'), 403);
        abort_unless(in_array($case->oic_status, ['not_submitted', 'returned', 'additional_statements', 'additional_evidence', 'corrections_required'], true), 422, 'The case cannot be submitted to the OIC in its current state.');

        $validated = $request->validate([
            'investigation_report' => ['required', 'string', 'min:50', 'max:100000'],
            'receiving_oic_id' => ['required', 'integer', Rule::exists('users', 'id')],
            'submission_confirmed' => ['required', 'accepted'],
        ]);
        $receivingOic = User::findOrFail($validated['receiving_oic_id']);
        abort_unless(
            $receivingOic->hasRole('oic') || $receivingOic->hasRole('superadmin'),
            422,
            'The receiving officer must have the OIC or Super Administrator role.',
        );
        abort_unless(in_array($case->workflow_status, ['investigation_report_prepared', 'returned_for_further_investigation', 'additional_statements', 'additional_evidence', 'corrections_required'], true), 422, 'Prepare the investigation report before submitting to the OIC.');

        $case->update([
            'investigation_report' => $validated['investigation_report'],
            'oic_status' => 'submitted',
            'oic_submitted_at' => now(),
            'workflow_status' => 'pending_oic_review',
            'assigned_investigator_id' => $case->assigned_investigator_id ?? $request->user()->id,
        ]);

        $caseFile = $snapshotService->create($case, $validated['investigation_report']);
        $submission = CaseSubmission::create([
            'case_id' => $case->id,
            'submitted_by' => $request->user()->id,
            'receiving_oic_id' => $receivingOic->id,
            'submission_reference' => sprintf('GPF/OIC/%d/%05d', now()->year, (int) CaseSubmission::whereYear('created_at', now()->year)->count() + 1),
            'status' => 'submitted',
            'submitted_at' => now(),
            'case_file' => $caseFile,
            'case_file_hash' => [
                'algorithm' => 'sha256',
                'hash' => hash('sha256', json_encode($caseFile, JSON_THROW_ON_ERROR)),
            ],
            'investigation_report' => $validated['investigation_report'],
        ]);

        $audit->log('submitted_oic', 'case_submissions', $submission, [], [
            'submission_reference' => $submission->submission_reference,
            'case_id' => $case->id,
            'status' => $submission->status,
            'case_file_hash' => $submission->case_file_hash,
            'receiving_oic_id' => $submission->receiving_oic_id,
        ]);

        return redirect()->route('cid.cases.show', ['case' => $case, 'tab' => 'oic'])
            ->with('oic_action', "Completed investigation file {$submission->submission_reference} submitted to the OIC.");
    }

    public function decide(
        Request $request,
        PoliceCase $case,
        AuditService $audit,
        CaseStatusService $statusService,
    ): RedirectResponse {
        abort_unless($request->user()->hasPermission('cases.oic_decide'), 403);
        if ($request->input('decision') === 'approve_forward') {
            abort_unless($request->user()->hasPermission('cases.oic_forward'), 403);
        }
        abort_unless($case->oic_status === 'submitted', 422, 'The case does not have a submitted file awaiting OIC review.');

        $validated = $request->validate([
            'decision' => ['required', 'in:approve_forward,return_investigation,request_additional_statements,request_additional_evidence,request_corrections'],
            'comments' => ['required', 'string', 'min:10', 'max:5000'],
            'reason' => ['required_if:decision,return_investigation', 'nullable', 'string', 'min:10', 'max:3000'],
            'next_authority' => [
                'required_if:decision,approve_forward',
                'nullable',
                'string',
                Rule::in(['cid_supervisory']),
            ],
        ]);

        $submission = $case->submissions()->latest('submitted_at')->firstOrFail();
        abort_unless(
            $submission->receiving_oic_id === $request->user()->id
                || $request->user()->hasRole('superadmin'),
            403,
            'Only the receiving OIC or a Super Administrator can decide this case.',
        );
        $decision = DB::transaction(function () use ($validated, $case, $submission, $request, $statusService): OicDecision {
            $decision = OicDecision::create([
                'case_submission_id' => $submission->id,
                'case_id' => $case->id,
                'reviewing_officer_id' => $request->user()->id,
                'decision' => $validated['decision'],
                'comments' => $validated['comments'],
                'reason' => $validated['reason'] ?? null,
                'next_authority' => $validated['next_authority'] ?? null,
                'decided_at' => now(),
            ]);

            $statusService->oicDecision(
                $case,
                $validated['decision'],
                $validated['next_authority'] ?? null,
                $request->user()->id,
                $validated['reason'] ?? $validated['comments'],
            );
            $submission->update([
                'status' => $validated['decision'] === 'approve_forward' ? 'approved' : 'review_action_required',
            ]);

            return $decision;
        });

        $audit->log('oic_decision', 'oic_decisions', $decision, [], [
            'case_id' => $case->id,
            'submission_reference' => $submission->submission_reference,
            'decision' => $decision->decision,
            'comments' => $decision->comments,
            'reason' => $decision->reason,
            'next_authority' => $decision->next_authority,
            'reviewing_officer_id' => $decision->reviewing_officer_id,
            'decided_at' => $decision->decided_at->toIso8601String(),
        ]);

        return redirect()->route('cid.cases.show', ['case' => $case, 'tab' => 'oic'])
            ->with('oic_action', 'OIC decision recorded in the case history.');
    }
}
