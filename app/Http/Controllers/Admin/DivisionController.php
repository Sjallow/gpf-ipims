<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Division;
use App\Models\Region;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DivisionController extends Controller
{
    public function index()
    {
        $divisions = Division::with([
            'region',
            'creator',
            'updater',
        ])->latest()->paginate(15);

        return view('admin.divisions.index', compact('divisions'));
    }

    public function create()
    {
        $regions = Region::where('status', 'active')
            ->orderBy('name')
            ->get();

        return view('admin.divisions.create', compact('regions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'region_id' => [
                'required',
                Rule::exists('regions', 'id')
                    ->where(fn ($query) => $query->where('status', 'active')),
            ],
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('divisions', 'name')
                    ->where('region_id', $request->region_id),
            ],
            'code' => [
                'required',
                'string',
                'max:30',
                'alpha_dash',
                Rule::unique('divisions', 'code')
                    ->where('region_id', $request->region_id),
            ],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $validated['status'] = 'active';
        $validated['created_by'] = $request->user()->id;

        Division::create($validated);

        return redirect()
            ->route('admin.divisions.index')
            ->with('success', 'Division registered successfully.');
    }

    public function show(Division $division)
    {
        $division->load(['region', 'creator', 'updater']);

        return view('admin.divisions.show', compact('division'));
    }

    public function edit(Division $division)
    {
        $regions = Region::where('status', 'active')
            ->orderBy('name')
            ->get();

        return view('admin.divisions.edit', compact(
            'division',
            'regions'
        ));
    }

    public function update(Request $request, Division $division)
    {
        $validated = $request->validate([
            'region_id' => [
                'required',
                Rule::exists('regions', 'id')
                    ->where(fn ($query) => $query->where('status', 'active')),
            ],
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('divisions', 'name')
                    ->where('region_id', $request->region_id)
                    ->ignore($division->id),
            ],
            'code' => [
                'required',
                'string',
                'max:30',
                'alpha_dash',
                Rule::unique('divisions', 'code')
                    ->where('region_id', $request->region_id)
                    ->ignore($division->id),
            ],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $validated['updated_by'] = $request->user()->id;

        $division->update($validated);

        return redirect()
            ->route('admin.divisions.index')
            ->with('success', 'Division updated successfully.');
    }

    public function toggleStatus(Division $division)
    {
        $division->update([
            'status' => $division->status === 'active'
                ? 'inactive'
                : 'active',
            'updated_by' => auth()->id(),
        ]);

        return redirect()
            ->route('admin.divisions.index')
            ->with('success', 'Division status updated successfully.');
    }
}
