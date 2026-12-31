<?php

namespace App\Http\Controllers;

use App\Models\CaseSubmission;
use App\Models\Evidence;
use App\Models\Investigation;
use App\Models\PoliceCase;
use App\Models\PoliceStation;
use App\Models\Region;
use App\Models\Statement;
use App\Models\User;
use App\Services\AuditService;
use App\Services\CaseFileSnapshotService;
use App\Services\CaseStatusService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CIDController extends Controller
{
    public function show(
        Request $request,
        PoliceCase $case,
        AuditService $audit,
        CaseFileSnapshotService $snapshotService,
    ): View {
        $case->load(['region', 'policeStation']);
        $canViewStatements = $request->user()->hasPermission('statements.view');
        $canViewConfidential = $request->user()->hasPermission('statements.confidential');
        $statements = collect();

        if ($canViewStatements && request('tab') === 'statements') {
            $statements = Statement::with([
                'person',
                'recordingOfficer',
                'policeStation',
                'creator',
                'submitter',
                'parent',
                'relatedStatements',
            ])
                ->where('case_id', $case->id)
                ->when(! $canViewConfidential, fn ($query) => $query->whereNotIn('confidentiality', ['confidential', 'restricted']))
                ->latest()
                ->get();

            $audit->log('statement_accessed', 'statements', null, [], [
                'case_id' => $case->id,
                'statement_ids' => $statements->pluck('id')->all(),
            ]);
        }

        $casePersons = $case->persons()->orderBy('person_type')->orderBy('name')->get();
        $policeStations = PoliceStation::where('status', 'active')->orderBy('name')->get();
        $users = User::orderBy('name')->get();
        $submissions = collect();
        $currentSubmission = null;
        $oicDecisions = collect();
        $caseFile = [];
        $caseFileComponents = [];
        $oicUsers = collect();
        $caseFileRequirements = collect();
        if (request('tab') === 'oic') {
            abort_unless(
                $request->user()->hasPermission('cases.submit_oic')
                    || $request->user()->hasPermission('cases.oic_review'),
                403,
            );
            $submissions = CaseSubmission::with(['submitter', 'decisions.reviewingOfficer'])
                ->where('case_id', $case->id)
                ->latest('submitted_at')
                ->get();
            $oicDecisions = $submissions->flatMap(fn ($submission) => $submission->decisions)->sortByDesc('decided_at');
            $audit->log('oic_case_file_accessed', 'case_submissions', null, [], [
                'case_id' => $case->id,
                'submission_ids' => $submissions->pluck('id')->all(),
            ]);
        }
        if (request('tab') === 'case-file') {
            abort_unless(
                $request->user()->hasPermission('cases.submit_oic')
                    || $request->user()->hasPermission('cases.oic_review'),
                403,
            );
            $caseFile = $snapshotService->create($case, $case->investigation_report ?? '');
            $caseFileComponents = [
                ['key' => 'case_registration', 'label' => 'Case registration details', 'available' => true, 'count' => 1],
                ['key' => 'initial_complaint', 'label' => 'Initial complaint', 'available' => filled($case->complaintant) || filled($case->victim) || filled($case->initial_statement), 'count' => null],
                ['key' => 'complainant_statements', 'label' => 'Complainant statements', 'available' => $case->statements()->where('category', 'complainant')->exists(), 'count' => $case->statements()->where('category', 'complainant')->count()],
                ['key' => 'witness_statements', 'label' => 'Witness statements', 'available' => $case->statements()->where('category', 'witness')->exists(), 'count' => $case->statements()->where('category', 'witness')->count()],
                ['key' => 'voluntary_statements', 'label' => 'Voluntary statements', 'available' => $case->statements()->where('category', 'voluntary')->exists(), 'count' => $case->statements()->where('category', 'voluntary')->count()],
                ['key' => 'cautionary_statements', 'label' => 'Cautionary statements', 'available' => $case->statements()->where('category', 'cautionary')->exists(), 'count' => $case->statements()->where('category', 'cautionary')->count()],
                ['key' => 'suspect_information', 'label' => 'Suspect information', 'available' => filled($case->suspect), 'count' => null],
                ['key' => 'evidence_records', 'label' => 'Evidence records', 'available' => $case->evidences()->exists(), 'count' => $case->evidences()->count()],
                ['key' => 'investigation_diary', 'label' => 'Investigation diary', 'available' => DB::table('investigation_activities')->where('case_id', $case->id)->exists(), 'count' => DB::table('investigation_activities')->where('case_id', $case->id)->count()],
                ['key' => 'investigation_activities', 'label' => 'Investigation activities', 'available' => $case->investigations()->exists(), 'count' => $case->investigations()->count()],
                ['key' => 'investigation_findings', 'label' => 'Investigation findings', 'available' => filled($case->investigation_findings), 'count' => null],
                ['key' => 'final_report', 'label' => 'Final investigation report', 'available' => filled($case->investigation_report), 'count' => null],
            ];
            $caseFileRequirements = $case->fileRequirements()->get()->keyBy('component_key');
            $caseFileComponents = array_map(function (array $component) use ($caseFileRequirements): array {
                $requirement = $caseFileRequirements->get($component['key']);
                $component['status'] = $requirement?->status ?? ($component['available'] ? 'available' : 'missing');
                $component['notes'] = $requirement?->notes;

                return $component;
            }, $caseFileComponents);
            $audit->log('case_file_previewed', 'cases', $case, [], [
                'case_id' => $case->id,
                'component_status' => $caseFileComponents,
            ]);
            $currentSubmission = $case->submissions()->latest('submitted_at')->first();
        }
        if ($request->user()->hasPermission('cases.submit_oic')) {
            $oicUsers = User::whereHas('roles', fn ($query) => $query->whereIn('slug', ['oic', 'superadmin']))
                ->orderBy('name')
                ->get();
        }

        return view('cid.show', compact(
            'case',
            'statements',
            'casePersons',
            'policeStations',
            'users',
            'canViewStatements',
            'canViewConfidential',
            'submissions',
            'oicDecisions',
            'caseFile',
            'caseFileComponents',
            'oicUsers',
            'currentSubmission',
            'caseFileRequirements',
        ));
    }

    public function index(): View
    {
        $cases = PoliceCase::with(['investigations' => fn ($query) => $query->latest()])
            ->latest()
            ->get();
        $regions = Region::where('status', 'active')->orderBy('name')->get();
        $policeStations = PoliceStation::where('status', 'active')->orderBy('name')->get();

        $metrics = [
            'total' => PoliceCase::count(),
            'new' => PoliceCase::whereDate('created_at', today())->count(),
            'investigating' => PoliceCase::whereIn('status', ['pending', 'in_progress', 'under_investigation'])->count(),
            'pending_approval' => PoliceCase::where('supervisor_status', 'pending')->count(),
            'prosecution' => PoliceCase::whereNotNull('forwarded_for_prosecution_at')->count(),
            'concluded' => PoliceCase::where('status', 'concluded')->count(),
            'overdue' => PoliceCase::where('investigation_due_at', '<', today())
                ->whereNotIn('status', ['concluded', 'closed'])->count(),
        ];
        $command = [
            'regions' => Region::withCount('cases')->orderByDesc('cases_count')->get(),
            'offence_categories' => PoliceCase::selectRaw('category, count(*) as total')->groupBy('category')->get(),
            'investigator_performance' => PoliceCase::selectRaw('assigned_investigator, count(*) as total')
                ->whereNotNull('assigned_investigator')->groupBy('assigned_investigator')->orderByDesc('total')->get(),
            'divisions' => DB::table('cases')->join('police_stations', 'cases.police_station_id', '=', 'police_stations.id')
                ->join('divisions', 'police_stations.division_id', '=', 'divisions.id')
                ->selectRaw('divisions.name as division, count(*) as total')->groupBy('divisions.name')->get(),
            'stations' => DB::table('cases')->join('police_stations', 'cases.police_station_id', '=', 'police_stations.id')
                ->selectRaw('police_stations.name as station, count(*) as total')->groupBy('police_stations.name')->get(),
        ];
        $evidences = Evidence::whereHas('case')->latest()->limit(50)->get();

        return view('cid.index', compact('cases', 'regions', 'policeStations', 'metrics', 'command', 'evidences'));
    }

    public function seriousCrimeIndex(): View
    {
        $cases = PoliceCase::with(['investigations' => fn ($query) => $query->latest()])
            ->where('category', 'Serious Crime')
            ->latest()
            ->get();
        $regions = Region::where('status', 'active')->orderBy('name')->get();

        return view('serious-crime.index', compact('cases', 'regions'));
    }

    public function storeSeriousCrime(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'investigating_officer' => ['required', 'string', 'max:255'],
            'summary' => ['required', 'string', 'max:5000'],
            'region_id' => ['required', 'integer', 'exists:regions,id'],
            'confidentiality' => ['nullable', 'in:internal,confidential,restricted'],
            'date_reported' => ['nullable', 'date'],
            'police_station_id' => ['nullable', 'integer', 'exists:police_stations,id'],
            'offence_nature' => ['nullable', 'string', 'max:255'],
            'complaintant_name' => ['nullable', 'string', 'max:255'],
            'complaintant_contact' => ['nullable', 'string', 'max:255'],
            'complaintant_address' => ['nullable', 'string', 'max:255'],
            'victim_name' => ['nullable', 'string', 'max:255'],
            'victim_contact' => ['nullable', 'string', 'max:255'],
            'victim_address' => ['nullable', 'string', 'max:255'],
            'suspect_name' => ['nullable', 'string', 'max:255'],
            'suspect_contact' => ['nullable', 'string', 'max:255'],
            'suspect_address' => ['nullable', 'string', 'max:255'],
            'incident_location' => ['nullable', 'string', 'max:255'],
            'initial_statement' => ['nullable', 'string', 'max:5000'],
            'reporting_officer' => ['nullable', 'string', 'max:255'],
            'assigned_investigator' => ['nullable', 'string', 'max:255'],
            'investigation_team' => ['nullable', 'string', 'max:1000'],
            'investigation_due_at' => ['nullable', 'date'],
        ]);

        DB::transaction(function () use ($validated, $request) {
            $year = now()->year;
            $sequence = (int) PoliceCase::whereYear('created_at', $year)->count() + 1;
            $caseNumber = sprintf('GPF/SRK/%d/%05d', $year, $sequence);

            $caseData = $validated;
            unset($caseData['complaintant_name'], $caseData['complaintant_contact'], $caseData['complaintant_address']);
            unset($caseData['victim_name'], $caseData['victim_contact'], $caseData['victim_address']);
            unset($caseData['suspect_name'], $caseData['suspect_contact'], $caseData['suspect_address']);
            unset($caseData['investigation_team']);
            $policeCase = PoliceCase::create([
                ...$caseData,
                'complaintant' => ['name' => $validated['complaintant_name'] ?? null, 'contact' => $validated['complaintant_contact'] ?? null, 'address' => $validated['complaintant_address'] ?? null],
                'victim' => ['name' => $validated['victim_name'] ?? null, 'contact' => $validated['victim_contact'] ?? null, 'address' => $validated['victim_address'] ?? null],
                'suspect' => ['name' => $validated['suspect_name'] ?? null, 'contact' => $validated['suspect_contact'] ?? null, 'address' => $validated['suspect_address'] ?? null],
                'investigation_team' => array_values(array_filter(array_map('trim', explode(',', $validated['investigation_team'] ?? '')))),
                'category' => 'Serious Crime',
                'case_number' => $caseNumber,
                'status' => 'pending',
                'administrative_status' => 'active',
                'registered_by' => $request->user()->id,
            ]);

            Investigation::create([
                'case_id' => $policeCase->id,
                'status' => 'pending',
                'administrative_status' => 'active',
                'officer' => $validated['assigned_investigator'] ?? $validated['investigating_officer'],
                'summary' => $validated['summary'],
                'assigned_by' => $request->user()->id,
            ]);
        });

        return redirect()
            ->route('serious-crime.index')
            ->with('success', 'Serious crime registered successfully.');
    }

    public function updateInvestigation(Request $request, PoliceCase $case): RedirectResponse
    {
        $validated = $request->validate([
            'activity_type' => ['required', 'string', 'max:100'],
            'activity_at' => ['required', 'date'],
            'details' => ['required', 'string', 'max:5000'],
            'officer' => ['nullable', 'string', 'max:255'],
            'investigation_findings' => ['nullable', 'string', 'max:5000'],
            'outstanding_tasks' => ['nullable', 'string', 'max:5000'],
        ]);
        DB::table('investigation_activities')->insert([
            'case_id' => $case->id,
            'activity_type' => $validated['activity_type'],
            'activity_at' => $validated['activity_at'],
            'details' => $validated['details'],
            'officer' => $validated['officer'] ?? null,
            'recorded_by' => $request->user()->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $case->update([
            'investigation_findings' => $validated['investigation_findings'] ?? $case->investigation_findings,
            'outstanding_tasks' => $validated['outstanding_tasks'] ?? $case->outstanding_tasks,
            'status' => 'under_investigation',
        ]);

        return redirect()->route('cid.index')->with('cid_action', 'Investigation activity recorded.');
    }

    public function updateProsecution(Request $request, PoliceCase $case): RedirectResponse
    {
        $validated = $request->validate([
            'prosecutor_information' => ['nullable', 'string', 'max:255'],
            'date_forwarded' => ['nullable', 'date'],
            'court_name' => ['nullable', 'string', 'max:255'],
            'court_case_number' => ['nullable', 'string', 'max:255'],
            'hearing_dates' => ['nullable', 'string', 'max:1000'],
            'court_decisions' => ['nullable', 'string', 'max:1000'],
            'final_outcome' => ['nullable', 'string', 'max:5000'],
        ]);
        DB::table('prosecution_records')->updateOrInsert(['case_id' => $case->id], [
            ...$validated,
            'hearing_dates' => json_encode(array_values(array_filter(array_map('trim', explode(',', $validated['hearing_dates'] ?? ''))))),
            'court_decisions' => json_encode(array_values(array_filter(array_map('trim', explode(',', $validated['court_decisions'] ?? ''))))),
            'recorded_by' => $request->user()->id,
            'updated_at' => now(),
            'created_at' => now(),
        ]);
        $case->update(['forwarded_for_prosecution_at' => now(), 'status' => 'forwarded_for_prosecution']);

        return redirect()->route('cid.index')->with('cid_action', 'Prosecution and court record updated.');
    }

    public function concludeCase(
        Request $request,
        PoliceCase $case,
        CaseStatusService $statusService,
        AuditService $audit,
    ): RedirectResponse {
        abort_unless($request->user()->hasPermission('cases.close'), 403);
        $case = $statusService->conclude($case, $request->user()->id, 'Authorized final disposition recorded.');
        $audit->log('case_final_disposition', 'cases', $case, [], [
            'final_disposition' => $case->final_disposition,
            'administrative_status' => $case->administrative_status,
        ]);

        return redirect()->route('cid.index')->with('cid_action', 'Case concluded.');
    }

    public function approveCase(PoliceCase $case): RedirectResponse
    {
        $case->update(['supervisor_status' => 'approved']);

        return redirect()->route('cid.index')->with('cid_action', 'Case approved by supervisor.');
    }

    public function addCustody(Request $request, Evidence $evidence): RedirectResponse
    {
        $validated = $request->validate([
            'handled_at' => ['required', 'date'],
            'from_person' => ['nullable', 'string', 'max:255'],
            'to_person' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'remarks' => ['nullable', 'string', 'max:2000'],
        ]);
        DB::table('evidence_custody_events')->insert([
            ...$validated,
            'evidence_id' => $evidence->id,
            'recorded_by' => $request->user()->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('cid.index')->with('cid_action', 'Evidence custody history updated.');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'investigating_officer' => ['required', 'string', 'max:255'],
            'summary' => ['required', 'string', 'max:5000'],
            'region_id' => ['required', 'integer', 'exists:regions,id'],
            'confidentiality' => ['nullable', 'in:internal,confidential,restricted'],
        ]);

        DB::transaction(function () use ($validated, $request) {
            $year = now()->year;
            $sequence = (int) PoliceCase::whereYear('created_at', $year)->count() + 1;
            $caseNumber = sprintf('GPF/SRK/%d/%05d', $year, $sequence);

            $policeCase = PoliceCase::create([
                ...$validated,
                'case_number' => $caseNumber,
                'status' => 'pending',
                'registered_by' => $request->user()->id,
            ]);

            Investigation::create([
                'case_id' => $policeCase->id,
                'status' => 'pending',
                'officer' => $validated['investigating_officer'],
                'summary' => $validated['summary'],
                'assigned_by' => $request->user()->id,
            ]);
        });

        return redirect()->route('cid.index')->with('cid_action', 'Case registered successfully.');
    }

    public function returnCase(Request $request, string $case): RedirectResponse
    {
        $validated = $request->validate([
            'destination' => ['required', 'in:CID Officer,CID Senior Officer'],
            'remarks' => ['required', 'string', 'min:10', 'max:2000'],
        ]);

        $policeCase = PoliceCase::whereKey($case)
            ->orWhere('case_number', $case)
            ->firstOrFail();

        $policeCase->update(['status' => 'pending']);
        $policeCase->investigations()->latest()->first()?->update([
            'status' => 'pending',
            'summary' => $validated['remarks'],
        ]);

        return redirect()->route('cid.index')->with(
            'cid_action',
            "Case {$policeCase->case_number} returned to {$validated['destination']} for further investigation: {$validated['remarks']}",
        );
    }
}
