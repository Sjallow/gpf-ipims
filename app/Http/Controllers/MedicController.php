<?php

namespace App\Http\Controllers;

use App\Models\MedicPatient;
use App\Models\MedicVisit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MedicController extends Controller
{
    public function index(): View
    {
        $patients = MedicPatient::withCount('visits')->latest()->paginate(15);
        $todayVisits = MedicVisit::whereDate('visited_at', today())->count();

        return view('piu.medic.index', compact('patients', 'todayVisits'));
    }

    public function storePatient(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'date_of_birth' => ['nullable', 'date'],
            'sex' => ['nullable', 'string', 'in:male,female,other'],
            'telephone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:2000'],
            'allergies' => ['nullable', 'string', 'max:3000'],
            'medical_notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $validated['patient_number'] = 'MED-'.now()->format('YmdHis').'-'.random_int(100, 999);
        $validated['created_by'] = $request->user()->id;
        MedicPatient::create($validated);

        return back()->with('success', 'Patient registered successfully.');
    }

    public function show(MedicPatient $patient): View
    {
        $patient->load(['visits' => fn ($query) => $query->latest('visited_at')]);

        return view('piu.medic.show', compact('patient'));
    }

    public function storeVisit(Request $request, MedicPatient $patient): RedirectResponse
    {
        $validated = $request->validate([
            'visited_at' => ['required', 'date'],
            'visit_type' => ['required', 'string', 'in:consultation,emergency,follow_up,screening'],
            'complaint' => ['nullable', 'string', 'max:3000'],
            'diagnosis' => ['nullable', 'string', 'max:3000'],
            'treatment' => ['nullable', 'string', 'max:3000'],
            'prescription' => ['nullable', 'string', 'max:3000'],
            'notes' => ['nullable', 'string', 'max:3000'],
        ]);

        $validated['medic_patient_id'] = $patient->id;
        $validated['attending_user_id'] = $request->user()->id;
        $validated['created_by'] = $request->user()->id;
        MedicVisit::create($validated);

        return back()->with('success', 'Medical visit recorded.');
    }
}
