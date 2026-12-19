<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Region;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RegionController extends Controller
{
    public function index(): View
    {
        $regions = Region::with(['creator', 'updater'])
            ->latest()
            ->paginate(15);

        return view('admin.regions.index', compact('regions'));
    }

    public function create(): View
    {
        return view('admin.regions.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:regions,name'],
            'code' => ['required', 'string', 'max:30', 'alpha_dash', 'unique:regions,code'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $validated['status'] = 'active';
        $validated['created_by'] = $request->user()->id;

        Region::create($validated);

        return redirect()
            ->route('admin.regions.index')
            ->with('success', 'Region registered successfully.');
    }

    public function show(Region $region): View
    {
        return view('admin.regions.show', compact('region'));
    }

    public function edit(Region $region): View
    {
        return view('admin.regions.edit', compact('region'));
    }

    public function update(Request $request, Region $region): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:regions,name,' . $region->id],
            'code' => ['required', 'string', 'max:30', 'alpha_dash', 'unique:regions,code,' . $region->id],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $validated['updated_by'] = $request->user()->id;

        $region->update($validated);

        return redirect()
            ->route('admin.regions.index')
            ->with('success', 'Region updated successfully.');
    }

    public function toggleStatus(Region $region): RedirectResponse
    {
        $region->update([
            'status' => $region->status === 'active' ? 'inactive' : 'active',
            'updated_by' => auth()->id(),
        ]);

        return redirect()
            ->route('admin.regions.index')
            ->with('success', 'Region status updated successfully.');
    }
}
