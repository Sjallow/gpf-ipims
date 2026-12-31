<?php

namespace App\Http\Controllers;

use App\Models\CaseSubmission;
use App\Models\CidSupervisoryAssignment;
use App\Models\CidSupervisoryReview;
use App\Models\PoliceCase;
use App\Models\PoliceStation;
use App\Models\Region;
use App\Models\User;
use App\Services\AuditService;
use App\Services\CaseFileSnapshotService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CidSupervisoryReviewController extends Controller
{
    private const STAGES = [
        'registering_officer',
        'in_charge',
        'second_in_command',
        'o_c',
        'cmc',
        'prosecutions',
        'aig_of_crime',
    ];

    public function assignmentManagement(Request $request, AuditService $audit): View
    {
        abort_unless($request->user()->hasPermission('cid.supervisory.assign'), 403);
        $users = User::orderBy('name')->get();
        $regions = Region::where('status', 'active')->orderBy('name')->get();
        $stations = PoliceStation::where('status', 'active')->orderBy('name')->get();
        $assignments = CidSupervisoryAssignment::with('user')->latest()->get();
        $audit->log('cid_supervisory_assignment_management_accessed', 'cid_supervisory_assignments', null, [], [
            'assignment_ids' => $assignments->pluck('id')->all(),
        ]);

        return view('cid.supervisory-review.assignments', compact('users', 'regions', 'stations', 'assignments'));
    }

    public function storeAssignment(Request $request, AuditService $audit): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('cid.supervisory.assign'), 403);
        $validated = $request->validate([
            'user_id' => ['required', 'integer', Rule::exists('users', 'id')],
            'scope_type' => ['required', 'in:all,station,region'],
            'scope_id' => ['required_unless:scope_type,all', 'nullable', 'integer'],
            'designation' => ['nullable', 'in:registering_officer,in_charge,second_in_command,o_c,cmc'],
            'active' => ['required', 'boolean'],
        ]);
        $user = User::findOrFail($validated['user_id']);
        abort_unless(
            $user->hasPermission('cid.supervisory.view')
                && $user->hasPermission('cid.supervisory.review'),
            422,
            'The assigned user must have CID supervisory view and review permissions.',
        );
        if ($validated['scope_type'] === 'station') {
            abort_unless(DB::table('police_stations')->whereKey($validated['scope_id'])->exists(), 422);
        }
        if ($validated['scope_type'] === 'region') {
            abort_unless(DB::table('regions')->whereKey($validated['scope_id'])->exists(), 422);
        }
        $assignment = CidSupervisoryAssignment::updateOrCreate(
            [
                'user_id' => $user->id,
                'scope_type' => $validated['scope_type'],
                'scope_id' => $validated['scope_type'] === 'all' ? null : $validated['scope_id'],
                'designation' => $validated['designation'] ?? null,
            ],
            ['active' => (bool) $validated['active']],
        );
        $audit->log('cid_supervisory_assignment_updated', 'cid_supervisory_assignments', $assignment, [], [
            'user_id' => $user->id,
            'designation' => $assignment->designation,
            'scope_type' => $assignment->scope_type,
            'scope_id' => $assignment->scope_id,
            'active' => $assignment->active,
        ]);

        return redirect()->route('cid.supervisory-review.assignment')
            ->with('supervisory_action', 'CID supervisory organizational assignment saved.');
    }

    public function dashboard(Request $request, AuditService $audit): View
    {
        abort_unless($request->user()->hasPermission('cid.supervisory.view'), 403);
        $this->ensureSupervisoryAssignment($request->user());
        $user = $request->user();

        $base = PoliceCase::query()
            ->where(function ($query) use ($user): void {
                $query->where(function ($query) use ($user): void {
                    $query->whereNull('cid_official_stage')
                        ->where('registered_by', $user->id);
                })->orWhere(function ($query) use ($user): void {
                    $query->whereNotNull('cid_official_stage')
                        ->where(function ($query) use ($user): void {
                            $query->where('cid_official_current_authority_id', $user->id)
                                ->orWhereNotNull('cid_official_outcome')
                                ->orWhereHas('supervisoryReviews', function ($query) use ($user): void {
                                    $query->where('workflow_type', 'official')
                                        ->where('action_type', 'forwarded')
                                        ->where('reviewing_officer_id', $user->id);
                                });
                        });
                });
            })
            ->where(function ($query) use ($user): void {
                $this->applyOrganizationalScope($query, $user);
            });

        $summary = [
            'awaiting' => (clone $base)->where(function ($query) use ($user): void {
                $query->where(function ($query) use ($user): void {
                    $query->whereNull('cid_official_stage')->where('registered_by', $user->id);
                })->orWhere(function ($query) use ($user): void {
                    $query->where('cid_official_current_authority_id', $user->id)
                        ->whereIn('cid_official_status', ['awaiting_review', 'forwarded']);
                });
            })->count(),
            'returned' => (clone $base)->where('cid_official_current_authority_id', $user->id)
                ->where('cid_official_status', 'returned_to_office')->count(),
            'under_review' => (clone $base)->where('cid_official_current_authority_id', $user->id)
                ->where('cid_official_status', 'under_review')->count(),
            'forwarded' => (clone $base)->whereHas('supervisoryReviews', function ($query) use ($user): void {
                $query->where('workflow_type', 'official')
                    ->where('action_type', 'forwarded')
                    ->where('reviewing_officer_id', $user->id);
            })->count(),
            'resubmission' => (clone $base)->where('cid_official_current_authority_id', $user->id)
                ->where('cid_official_status', 'awaiting_resubmission')->count(),
            'completed' => (clone $base)->where(function ($query): void {
                $query->whereIn('cid_official_status', ['completed', 'disposed'])
                    ->orWhereNotNull('final_disposition')
                    ->orWhereIn('cid_official_stage', ['prosecutions', 'aig_of_crime']);
            })->count(),
        ];

        $cases = (clone $base)
            ->with([
                'region',
                'policeStation',
                'registeredBy',
                'officialCurrentAuthority',
                'officialSubmission',
            ])
            ->when($request->filled('case_reference'), fn ($query) => $query->where('case_number', 'like', '%'.$request->string('case_reference').'%'))
            ->when($request->filled('offence'), fn ($query) => $query->where('category', 'like', '%'.$request->string('offence').'%'))
            ->when($request->filled('region_id'), fn ($query) => $query->where('region_id', $request->integer('region_id')))
            ->when($request->filled('police_station_id'), fn ($query) => $query->where('police_station_id', $request->integer('police_station_id')))
            ->when($request->filled('registering_officer_id'), fn ($query) => $query->where('registered_by', $request->integer('registering_officer_id')))
            ->when($request->filled('current_authority_id'), fn ($query) => $query->where('cid_official_current_authority_id', $request->integer('current_authority_id')))
            ->when($request->filled('date_received'), fn ($query) => $query->whereDate('cid_official_received_at', $request->date('date_received')))
            ->when($request->filled('workflow_status'), fn ($query) => $query->where('cid_official_status', $request->string('workflow_status')))
            ->latest('cid_official_received_at')
            ->paginate(20)
            ->withQueryString();

        $audit->log('cid_official_dashboard_accessed', 'cid_supervisory_reviews', null, [], [
            'case_ids' => $cases->getCollection()->pluck('id')->all(),
        ]);

        $regions = Region::where('status', 'active')->orderBy('name')->get();
        $stations = PoliceStation::where('status', 'active')->orderBy('name')->get();
        $officers = User::orderBy('name')->get();

        return view('cid.supervisory-review.index', compact('cases', 'summary', 'regions', 'stations', 'officers'));
    }

    public function show(Request $request, PoliceCase $case, AuditService $audit): View
    {
        abort_unless($request->user()->hasPermission('cid.supervisory.view'), 403);
        $this->ensureCaseAccess($request->user(), $case);
        $case->load(['region', 'policeStation', 'registeredBy', 'officialCurrentAuthority', 'officialSubmission']);
        $submission = $case->officialSubmission;
        $history = $case->supervisoryReviews()
            ->where('workflow_type', 'official')
            ->with(['reviewingOfficer', 'assignedOfficer'])
            ->latest('action_at')
            ->get();
        $officers = User::orderBy('name')->get();
        $audit->log('cid_official_case_accessed', 'cid_supervisory_reviews', null, [], [
            'case_id' => $case->id,
            'stage' => $case->cid_official_stage,
        ]);

        return view('cid.supervisory-review.show', compact('case', 'submission', 'history', 'officers'));
    }

    public function submit(
        Request $request,
        PoliceCase $case,
        CaseFileSnapshotService $snapshotService,
        AuditService $audit,
    ): RedirectResponse {
        abort_unless($request->user()->hasPermission('cid.supervisory.review'), 403);
        abort_unless($request->user()->hasPermission('cid.supervisory.forward'), 403);
        $validated = $request->validate([
            'receiving_authority_id' => ['required', 'integer', Rule::exists('users', 'id')],
            'submission_confirmed' => ['required', 'accepted'],
        ]);
        $this->ensureOfficialAuthority($request->user(), 'registering_officer', $case);
        abort_unless($case->registered_by === $request->user()->id, 403, 'Only the Registering Officer who registered this case can submit it.');
        $initial = $case->cid_official_stage === null && $case->cid_official_status === null;
        $resubmission = $case->cid_official_stage === 'registering_officer'
            && $case->cid_official_status === 'awaiting_resubmission'
            && $case->cid_official_current_authority_id === $request->user()->id;
        abort_unless($initial || $resubmission, 422, 'This case file cannot be submitted in its current workflow state.');
        $receiving = User::findOrFail($validated['receiving_authority_id']);
        $this->ensureOfficialAuthority($receiving, 'in_charge', $case);

        $submission = DB::transaction(function () use ($case, $request, $receiving, $snapshotService, $initial): CaseSubmission {
            $report = (string) ($case->investigation_report ?? '');
            $file = $snapshotService->create($case, $report);
            $version = (int) CaseSubmission::where('case_id', $case->id)->where('workflow_type', 'official')->count() + 1;
            $submission = CaseSubmission::create([
                'case_id' => $case->id,
                'submitted_by' => $request->user()->id,
                'receiving_authority_id' => $receiving->id,
                'submission_reference' => sprintf('GPF/CID/%d/%05d', now()->year, (int) CaseSubmission::whereYear('created_at', now()->year)->count() + 1),
                'status' => 'submitted',
                'workflow_type' => 'official',
                'submitted_at' => now(),
                'case_file' => $file,
                'case_file_hash' => ['algorithm' => 'sha256', 'hash' => hash('sha256', json_encode($file, JSON_THROW_ON_ERROR))],
                'investigation_report' => $report,
            ]);
            CidSupervisoryReview::create([
                'case_id' => $case->id,
                'case_submission_id' => $submission->id,
                'workflow_type' => 'official',
                'action_type' => $initial ? 'submitted' : 'resubmitted',
                'workflow_stage' => 'registering_officer',
                'previous_workflow_stage' => $initial ? null : 'registering_officer',
                'new_workflow_stage' => 'in_charge',
                'reviewing_officer_id' => $request->user()->id,
                'reviewing_designation' => 'registering_officer',
                'status' => 'submitted',
                'decision' => $initial ? 'submitted' : 'resubmitted',
                'review_decision' => $initial ? 'submitted' : 'resubmitted',
                'comments' => $initial ? 'Case file submitted to In-Charge.' : 'Corrected case file resubmitted to In-Charge.',
                'receiving_authority' => 'in_charge',
                'next_receiving_officer_id' => $receiving->id,
                'next_receiving_authority' => 'in_charge',
                'case_file_version' => $version,
                'previous_status' => $initial ? null : 'awaiting_resubmission',
                'new_status' => 'awaiting_review',
                'reviewed_at' => now(),
                'action_at' => now(),
            ]);
            $case->update([
                'cid_official_stage' => 'in_charge',
                'cid_official_status' => 'awaiting_review',
                'cid_official_current_authority_id' => $receiving->id,
                'cid_official_submission_id' => $submission->id,
                'cid_official_received_at' => now(),
                'cid_official_completed_at' => null,
                'cid_official_outcome' => null,
            ]);

            return $submission;
        });
        $audit->log('cid_official_case_file_submitted', 'case_submissions', $submission, [], [
            'case_id' => $case->id,
            'submission_reference' => $submission->submission_reference,
            'receiving_authority_id' => $receiving->id,
            'action' => $initial ? 'submitted' : 'resubmitted',
        ]);

        return redirect()->route('cid.supervisory-review.dashboard')
            ->with('supervisory_action', $initial ? 'Case file submitted to In-Charge.' : 'Corrected case file resubmitted to In-Charge.');
    }

    public function start(Request $request, PoliceCase $case, AuditService $audit): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('cid.supervisory.review'), 403);
        $stage = $case->cid_official_stage;
        abort_unless(in_array($stage, self::STAGES, true), 422);
        $this->ensureOfficialAuthority($request->user(), $stage, $case);
        abort_unless($case->cid_official_current_authority_id === $request->user()->id, 403);
        $previousStatus = $case->cid_official_status;
        abort_unless(in_array($previousStatus, ['awaiting_review', 'forwarded', 'returned_to_office'], true), 422, 'The file is not awaiting review.');
        DB::transaction(function () use ($case, $request, $stage, $previousStatus): void {
            $case->update(['cid_official_status' => 'under_review']);
            CidSupervisoryReview::create([
                'case_id' => $case->id,
                'case_submission_id' => $case->cid_official_submission_id,
                'workflow_type' => 'official',
                'action_type' => 'started',
                'workflow_stage' => $stage,
                'previous_workflow_stage' => $stage,
                'new_workflow_stage' => $stage,
                'reviewing_officer_id' => $request->user()->id,
                'reviewing_designation' => $stage,
                'status' => 'under_review',
                'decision' => 'started',
                'review_decision' => 'started',
                'comments' => 'Review started.',
                'previous_status' => $previousStatus,
                'new_status' => 'under_review',
                'reviewed_at' => now(),
                'action_at' => now(),
            ]);
        });
        $audit->log('cid_official_review_started', 'cid_supervisory_reviews', null, [], [
            'case_id' => $case->id,
            'stage' => $stage,
            'reviewing_officer_id' => $request->user()->id,
        ]);

        return redirect()->route('cid.supervisory-review.show', $case)
            ->with('supervisory_action', 'Review started.');
    }

    public function decide(Request $request, PoliceCase $case, AuditService $audit): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('cid.supervisory.review'), 403);
        $stage = $case->cid_official_stage;
        abort_unless(in_array($stage, self::STAGES, true), 422);
        $this->ensureOfficialAuthority($request->user(), $stage, $case);
        abort_unless($case->cid_official_current_authority_id === $request->user()->id, 403);
        abort_unless($case->cid_official_status === 'under_review', 422, 'Start the review before recording a decision.');
        $validated = $request->validate([
            'decision' => ['required', 'in:forward,return'],
            'comments' => ['required', 'string', 'min:10', 'max:5000'],
            'reason_for_return' => ['required_if:decision,return', 'nullable', 'string', 'min:10', 'max:3000'],
            'next_receiving_officer_id' => ['nullable', 'integer', Rule::exists('users', 'id')],
            'next_receiving_authority' => ['nullable', 'in:registering_officer,in_charge,second_in_command,o_c,cmc,prosecutions,aig_of_crime'],
        ]);
        if ($validated['decision'] === 'forward') {
            abort_unless($request->user()->hasPermission('cid.supervisory.forward'), 403);
        } else {
            abort_unless($request->user()->hasPermission('cid.supervisory.return'), 403);
        }
        $target = $this->targetFor($stage, $validated['decision'], $validated['next_receiving_authority'] ?? null);
        if ($target['requires_officer']) {
            abort_unless(! empty($validated['next_receiving_officer_id']), 422, 'Select the next receiving officer.');
            $nextOfficer = User::findOrFail($validated['next_receiving_officer_id']);
            $this->ensureOfficialAuthority($nextOfficer, $target['stage'], $case);
        } else {
            $nextOfficer = null;
        }
        $previous = $case->cid_official_stage;
        $newStage = $target['stage'];
        $newStatus = $target['status'];
        $decision = DB::transaction(function () use ($case, $request, $validated, $previous, $newStage, $newStatus, $target, $nextOfficer): CidSupervisoryReview {
            $now = now();
            $review = CidSupervisoryReview::create([
                'case_id' => $case->id,
                'case_submission_id' => $case->cid_official_submission_id,
                'workflow_type' => 'official',
                'action_type' => $validated['decision'] === 'return' ? 'returned' : 'forwarded',
                'workflow_stage' => $previous,
                'previous_workflow_stage' => $previous,
                'new_workflow_stage' => $newStage,
                'reviewing_officer_id' => $request->user()->id,
                'reviewing_designation' => $previous,
                'status' => $newStatus,
                'decision' => $validated['decision'],
                'review_decision' => $validated['decision'],
                'comments' => $validated['comments'],
                'reason_for_return' => $validated['reason_for_return'] ?? null,
                'receiving_authority' => $target['authority'],
                'next_receiving_officer_id' => $nextOfficer?->id,
                'next_receiving_authority' => $target['authority'],
                'case_file_version' => (int) CaseSubmission::where('case_id', $case->id)->where('workflow_type', 'official')->count(),
                'previous_status' => 'under_review',
                'new_status' => $newStatus,
                'reviewed_at' => $now,
                'action_at' => $now,
            ]);
            $case->update([
                'cid_official_stage' => $newStage,
                'cid_official_status' => $newStatus,
                'cid_official_current_authority_id' => $nextOfficer?->id,
                'cid_official_received_at' => $target['status'] === 'awaiting_review' ? $now : $case->cid_official_received_at,
                'cid_official_completed_at' => in_array($newStage, ['prosecutions', 'aig_of_crime'], true) ? $now : null,
                'cid_official_outcome' => $target['status'] === 'completed' ? $target['authority'] : null,
            ]);

            return $review;
        });
        $audit->log('cid_official_decision', 'cid_supervisory_reviews', $decision, [], [
            'case_id' => $case->id,
            'reviewing_officer_id' => $request->user()->id,
            'previous_stage' => $previous,
            'new_stage' => $newStage,
            'decision' => $validated['decision'],
            'next_receiving_authority' => $target['authority'],
        ]);

        return redirect()->route('cid.supervisory-review.dashboard')
            ->with('supervisory_action', $validated['decision'] === 'return'
                ? 'File returned to the preceding authority.'
                : 'File forwarded to the next authorized authority.');
    }

    public function assign(Request $request, PoliceCase $case, AuditService $audit): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('cid.supervisory.assign'), 403);
        $validated = $request->validate([
            'assigned_to' => ['required', 'integer', Rule::exists('users', 'id')],
            'priority' => ['required', 'in:low,normal,high,urgent'],
            'due_at' => ['nullable', 'date'],
        ]);
        $assignee = User::findOrFail($validated['assigned_to']);
        abort_unless($assignee->hasPermission('cid.supervisory.review'), 422);
        $case->update([
            'cid_supervisory_assigned_to' => $assignee->id,
            'cid_supervisory_priority' => $validated['priority'],
            'cid_supervisory_due_at' => $validated['due_at'] ?? null,
        ]);
        $audit->log('cid_supervisory_assigned', 'cases', $case, [], [
            'assigned_to' => $assignee->id,
            'priority' => $validated['priority'],
        ]);

        return redirect()->route('cid.supervisory-review.dashboard')
            ->with('supervisory_action', 'CID supervisory review assigned.');
    }

    private function targetFor(string $stage, string $decision, ?string $authority): array
    {
        if ($decision === 'return') {
            return match ($stage) {
                'in_charge' => ['stage' => 'registering_officer', 'authority' => 'registering_officer', 'status' => 'awaiting_resubmission', 'requires_officer' => true],
                'second_in_command' => ['stage' => 'in_charge', 'authority' => 'in_charge', 'status' => 'returned_to_office', 'requires_officer' => true],
                'o_c' => ['stage' => 'second_in_command', 'authority' => 'second_in_command', 'status' => 'returned_to_office', 'requires_officer' => true],
                'cmc' => ['stage' => 'o_c', 'authority' => 'o_c', 'status' => 'returned_to_office', 'requires_officer' => true],
                default => abort(422, 'This authority cannot return the file.'),
            };
        }

        return match ($stage) {
            'in_charge' => ['stage' => 'second_in_command', 'authority' => 'second_in_command', 'status' => 'forwarded', 'requires_officer' => true],
            'second_in_command' => ['stage' => 'o_c', 'authority' => 'o_c', 'status' => 'forwarded', 'requires_officer' => true],
            'o_c' => match ($authority) {
                'cmc' => ['stage' => 'cmc', 'authority' => 'cmc', 'status' => 'forwarded', 'requires_officer' => true],
                'prosecutions' => ['stage' => 'prosecutions', 'authority' => 'prosecutions', 'status' => 'completed', 'requires_officer' => false],
                default => abort(422, 'O/C can forward only to CMC or Prosecutions.'),
            },
            'cmc' => match ($authority) {
                'prosecutions' => ['stage' => 'prosecutions', 'authority' => 'prosecutions', 'status' => 'completed', 'requires_officer' => false],
                'aig_of_crime' => ['stage' => 'aig_of_crime', 'authority' => 'aig_of_crime', 'status' => 'completed', 'requires_officer' => false],
                default => abort(422, 'CMC can forward only to Prosecutions or AIG of Crime.'),
            },
            default => abort(422, 'This authority cannot forward the file.'),
        };
    }

    private function ensureOfficialAuthority(User $user, string $designation, PoliceCase $case): void
    {
        abort_unless($user->hasPermission('cid.supervisory.review'), 403);
        $assignments = CidSupervisoryAssignment::where('user_id', $user->id)
            ->where('active', true)
            ->where('designation', $designation)
            ->get();
        $allowed = $assignments->contains(fn ($assignment): bool => match ($assignment->scope_type) {
            'all' => true,
            'station' => (int) $assignment->scope_id === (int) $case->police_station_id,
            'region' => (int) $assignment->scope_id === (int) $case->region_id,
            default => false,
        });
        abort_unless($allowed, 403, 'The user is not assigned to this authorised designation for this case.');
    }

    private function ensureSupervisoryAssignment(User $user): void
    {
        abort_unless(CidSupervisoryAssignment::where('user_id', $user->id)->where('active', true)->exists(), 403);
    }

    private function ensureCaseAccess(User $user, PoliceCase $case): void
    {
        $this->ensureSupervisoryAssignment($user);
        $assignments = CidSupervisoryAssignment::where('user_id', $user->id)->where('active', true)->get();
        $allowed = $assignments->contains(fn ($assignment): bool => match ($assignment->scope_type) {
            'all' => true,
            'station' => (int) $assignment->scope_id === (int) $case->police_station_id,
            'region' => (int) $assignment->scope_id === (int) $case->region_id,
            default => false,
        });
        abort_unless($allowed, 403, 'This case is outside your authorized CID supervisory organizational assignment.');

        $activeAuthority = $case->cid_official_current_authority_id === $user->id;
        $initialRegisteringOfficer = $case->cid_official_stage === null
            && $case->cid_official_status === null
            && $case->registered_by === $user->id;
        $forwardedByUser = $case->supervisoryReviews()
            ->where('workflow_type', 'official')
            ->where('action_type', 'forwarded')
            ->where('reviewing_officer_id', $user->id)
            ->exists();
        $completedHistoricalCase = filled($case->cid_official_outcome)
            || in_array($case->cid_official_status, ['completed', 'disposed'], true);

        if ($activeAuthority) {
            $this->ensureOfficialAuthority($user, $case->cid_official_stage, $case);
        } elseif ($initialRegisteringOfficer) {
            $this->ensureOfficialAuthority($user, 'registering_officer', $case);
        } elseif ($forwardedByUser) {
            return;
        } elseif ($completedHistoricalCase) {
            return;
        } else {
            abort(403, 'This case is not assigned to your current operational stage.');
        }
    }

    private function applyOrganizationalScope($query, User $user): void
    {
        $assignments = CidSupervisoryAssignment::where('user_id', $user->id)->where('active', true)->get();
        if ($assignments->contains(fn ($assignment): bool => $assignment->scope_type === 'all')) {
            return;
        }
        $stationIds = $assignments->where('scope_type', 'station')->pluck('scope_id')->filter()->all();
        $regionIds = $assignments->where('scope_type', 'region')->pluck('scope_id')->filter()->all();
        $query->where(function ($query) use ($stationIds, $regionIds): void {
            $query->whereIn('police_station_id', $stationIds)
                ->orWhereIn('region_id', $regionIds);
        });
    }
}
