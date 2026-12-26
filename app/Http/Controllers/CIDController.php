<?php

namespace App\Http\Controllers;

use App\Models\Investigation;
use App\Models\PoliceCase;
use App\Models\Region;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CIDController extends Controller
{
    public function index(): View
    {
        $cases = PoliceCase::with(['investigations' => fn ($query) => $query->latest()])
            ->latest()
            ->get();
        $regions = Region::where('status', 'active')->orderBy('name')->get();

        return view('cid.index', compact('cases', 'regions'));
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
        ]);

        DB::transaction(function () use ($validated, $request) {
            $year = now()->year;
            $sequence = (int) PoliceCase::whereYear('created_at', $year)->count() + 1;
            $caseNumber = sprintf('GPF/SRK/%d/%05d', $year, $sequence);

            $policeCase = PoliceCase::create([
                ...$validated,
                'category' => 'Serious Crime',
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

        return redirect()
            ->route('serious-crime.index')
            ->with('success', 'Serious crime registered successfully.');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'investigating_officer' => ['required', 'string', 'max:255'],
            'summary' => ['required', 'string', 'max:5000'],
            'region_id' => ['required', 'integer', 'exists:regions,id'],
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
