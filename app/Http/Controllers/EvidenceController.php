<?php

namespace App\Http\Controllers;

use App\Models\Evidence;
use App\Models\PoliceCase;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class EvidenceController extends Controller
{
    public function index(Request $request): View
    {
        $evidences = Evidence::with(['case', 'registeredBy'])
            ->when($request->filled('case_id'), fn ($query) => $query->where('case_id', $request->integer('case_id')))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $cases = PoliceCase::query()->orderByDesc('created_at')->get();

        return view('evidence.index', compact('evidences', 'cases'));
    }

    public function create(): View
    {
        $cases = PoliceCase::query()->orderByDesc('created_at')->get();

        return view('evidence.create', compact('cases'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'case_id' => ['required', 'integer', 'exists:cases,id'],
            'exhibit_number' => ['required', 'string', 'max:100', 'unique:evidences,exhibit_number'],
            'name' => ['required', 'string', 'max:255'],
            'evidence_type' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:5000'],
            'collected_at' => ['nullable', 'date'],
            'collection_location' => ['nullable', 'string', 'max:255'],
            'collected_by' => ['nullable', 'string', 'max:255'],
            'condition' => ['nullable', 'string', 'max:255'],
            'storage_location' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'string', 'max:100'],
            'attachments' => ['nullable', 'array', 'max:10'],
            'attachments.*' => ['file', 'max:20480'],
        ]);

        $validated['attachments'] = [];
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $attachment) {
                $validated['attachments'][] = $attachment->store('evidence', 'public');
            }
        }

        $validated['registered_by'] = $request->user()->id;
        Evidence::create($validated);

        return redirect()
            ->route('evidence.index')
            ->with('success', 'Evidence/exhibit registered successfully.');
    }

    public function destroy(Evidence $evidence): RedirectResponse
    {
        abort_unless(auth()->user()?->hasPermission('evidence.delete'), 403);

        foreach ($evidence->attachments ?? [] as $attachment) {
            Storage::disk('public')->delete($attachment);
        }

        $evidence->delete();

        return redirect()
            ->route('evidence.index')
            ->with('success', 'Evidence/exhibit deleted successfully.');
    }
}
