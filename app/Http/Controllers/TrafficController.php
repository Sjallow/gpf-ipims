<?php

namespace App\Http\Controllers;

use App\Models\TrafficFine;
use App\Models\TrafficLaw;
use App\Models\TrafficSpotCheck;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TrafficController extends Controller
{
    public function index(): View
    {
        $laws = TrafficLaw::query()->orderBy('reference')->get();
        $fines = TrafficFine::query()->with(['law', 'issuer'])->latest('issued_at')->get();
        $spotChecks = TrafficSpotCheck::query()->with('checker')->latest('checked_at')->get();

        return view('traffic.index', compact('laws', 'fines', 'spotChecks'));
    }

    public function storeLaw(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'reference' => ['required', 'string', 'max:50', 'unique:traffic_laws,reference'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'default_fine' => ['nullable', 'numeric', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        TrafficLaw::create([
            ...$validated,
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Traffic law added.');
    }

    public function updateLaw(Request $request, TrafficLaw $law): RedirectResponse
    {
        $validated = $request->validate([
            'reference' => ['required', 'string', 'max:50', Rule::unique('traffic_laws', 'reference')->ignore($law)],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'default_fine' => ['nullable', 'numeric', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $law->update([
            ...$validated,
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Traffic law updated.');
    }

    public function destroyLaw(TrafficLaw $law): RedirectResponse
    {
        $law->delete();

        return back()->with('success', 'Traffic law deleted.');
    }

    public function storeFine(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'reference' => ['required', 'string', 'max:50', 'unique:traffic_fines,reference'],
            'traffic_law_id' => ['nullable', 'integer', 'exists:traffic_laws,id'],
            'offender_name' => ['required', 'string', 'max:255'],
            'driving_license_number' => ['nullable', 'string', 'max:100'],
            'vehicle_registration' => ['required', 'string', 'max:100'],
            'offence' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
            'location' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0'],
            'status' => ['required', Rule::in(['unpaid', 'paid', 'waived'])],
            'issued_at' => ['required', 'date'],
        ]);

        TrafficFine::create([
            ...$validated,
            'issued_by' => $request->user()->id,
        ]);

        return back()->with('success', 'Traffic fine recorded.');
    }

    public function updateFineStatus(Request $request, TrafficFine $fine): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['unpaid', 'paid', 'waived'])],
        ]);

        $fine->update($validated);

        return back()->with('success', 'Traffic fine status updated.');
    }

    public function destroyFine(TrafficFine $fine): RedirectResponse
    {
        $fine->delete();

        return back()->with('success', 'Traffic fine deleted.');
    }

    public function storeSpotCheck(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'reference' => ['required', 'string', 'max:50', 'unique:traffic_spot_checks,reference'],
            'location' => ['required', 'string', 'max:255'],
            'checked_at' => ['required', 'date'],
            'vehicle_registration' => ['nullable', 'string', 'max:100'],
            'driver_name' => ['nullable', 'string', 'max:255'],
            'driving_license_number' => ['nullable', 'string', 'max:100'],
            'outcome' => ['required', 'string', 'max:100'],
            'observations' => ['nullable', 'string'],
        ]);

        TrafficSpotCheck::create([
            ...$validated,
            'checked_by' => $request->user()->id,
        ]);

        return back()->with('success', 'Spot check recorded.');
    }

    public function destroySpotCheck(TrafficSpotCheck $spotCheck): RedirectResponse
    {
        $spotCheck->delete();

        return back()->with('success', 'Spot check deleted.');
    }
}
