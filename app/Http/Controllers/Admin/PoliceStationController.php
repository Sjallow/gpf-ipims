<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Division;
use App\Models\PoliceStation;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PoliceStationController extends Controller
{
    public function index()
    {
        $stations = PoliceStation::with([
            'division.region',
            'creator',
            'updater',
        ])->latest()->paginate(15);

        return view('admin.police-stations.index', compact('stations'));
    }

    public function create()
    {
        $divisions = Division::with('region')
            ->where('status', 'active')
            ->whereHas('region', function ($query) {
                $query->where('status', 'active');
            })
            ->orderBy('name')
            ->get();

        return view('admin.police-stations.create', compact('divisions'));
    }

    public function store(Request $request, AuditService $audit)
    {
        $validated = $request->validate([
            'division_id' => [
                'required',
                Rule::exists('divisions', 'id')
                    ->where(fn ($query) => $query->where('status', 'active')),
            ],
            'name' => [
                'required',
                'string',
                'max:150',
                Rule::unique('police_stations', 'name')
                    ->where('division_id', $request->division_id),
            ],
            'code' => [
                'required',
                'string',
                'max:30',
                'alpha_dash',
                Rule::unique('police_stations', 'code')
                    ->where('division_id', $request->division_id),
            ],
            'address' => ['nullable', 'string', 'max:255'],
            'telephone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $validated['status'] = 'active';
        $validated['created_by'] = $request->user()->id;

        DB::transaction(function () use ($validated, $audit) {
            $station = PoliceStation::create($validated);

            $audit->log(
                'created',
                'police_stations',
                $station,
                [],
                $station->getAttributes(),
                'Police station registration.'
            );
        });

        return redirect()
            ->route('admin.police-stations.index')
            ->with('success', 'Police station registered successfully.');
    }

    public function show(PoliceStation $policeStation)
    {
        $policeStation->load([
            'division.region',
            'creator',
            'updater',
        ]);

        return view('admin.police-stations.show', compact('policeStation'));
    }

    public function edit(PoliceStation $policeStation)
    {
        $divisions = Division::with('region')
            ->where('status', 'active')
            ->whereHas('region', function ($query) {
                $query->where('status', 'active');
            })
            ->orderBy('name')
            ->get();

        return view('admin.police-stations.edit', compact(
            'policeStation',
            'divisions'
        ));
    }

    public function update(
        Request $request,
        PoliceStation $policeStation,
        AuditService $audit
    ) {
        $validated = $request->validate([
            'division_id' => [
                'required',
                Rule::exists('divisions', 'id')
                    ->where(fn ($query) => $query->where('status', 'active')),
            ],
            'name' => [
                'required',
                'string',
                'max:150',
                Rule::unique('police_stations', 'name')
                    ->where('division_id', $request->division_id)
                    ->ignore($policeStation->id),
            ],
            'code' => [
                'required',
                'string',
                'max:30',
                'alpha_dash',
                Rule::unique('police_stations', 'code')
                    ->where('division_id', $request->division_id)
                    ->ignore($policeStation->id),
            ],
            'address' => ['nullable', 'string', 'max:255'],
            'telephone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $oldValues = $policeStation->getAttributes();

        $validated['updated_by'] = $request->user()->id;

        DB::transaction(function () use (
            $policeStation,
            $validated,
            $oldValues,
            $audit
        ) {
            $policeStation->update($validated);

            $audit->log(
                'updated',
                'police_stations',
                $policeStation,
                $oldValues,
                $policeStation->fresh()->getAttributes(),
                'Police station information updated.'
            );
        });

        return redirect()
            ->route('admin.police-stations.index')
            ->with('success', 'Police station updated successfully.');
    }

    public function toggleStatus(
        PoliceStation $policeStation,
        AuditService $audit
    ) {
        $oldValues = $policeStation->getAttributes();

        $newStatus = $policeStation->status === 'active'
            ? 'inactive'
            : 'active';

        DB::transaction(function () use (
            $policeStation,
            $newStatus,
            $oldValues,
            $audit
        ) {
            $policeStation->update([
                'status' => $newStatus,
                'updated_by' => auth()->id(),
            ]);

            $audit->log(
                'status_changed',
                'police_stations',
                $policeStation,
                $oldValues,
                $policeStation->fresh()->getAttributes(),
                'Police station status changed.'
            );
        });

        return redirect()
            ->route('admin.police-stations.index')
            ->with('success', 'Police station status updated successfully.');
    }

    public function destroy(
        Request $request,
        PoliceStation $policeStation,
        AuditService $audit
    ) {
        $validated = $request->validate([
            'reason' => ['required', 'string', 'min:10', 'max:1000'],
        ]);

        if ($policeStation->policePosts()->exists()) {
            return redirect()
                ->route('admin.police-stations.index')
                ->with('error', 'This station cannot be deleted because it has registered police posts.');
        }

        DB::transaction(function () use (
            $policeStation,
            $validated,
            $audit
        ) {
            $oldValues = $policeStation->getAttributes();

            $audit->log(
                'deleted',
                'police_stations',
                $policeStation,
                $oldValues,
                [],
                $validated['reason']
            );

            $policeStation->delete();
        });

        return redirect()
            ->route('admin.police-stations.index')
            ->with('success', 'Police station deleted successfully.');
    }
}
