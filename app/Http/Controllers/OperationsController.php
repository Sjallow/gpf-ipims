<?php

namespace App\Http\Controllers;

use App\Models\EventPermit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OperationsController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();
        $permits = EventPermit::query()
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->latest('starts_at')
            ->paginate(20)
            ->withQueryString();

        return view('operations.index', [
            'permits' => $permits,
            'status' => $status,
        ]);
    }

    public function publicApply(): View
    {
        return view('operations.public-apply');
    }

    public function storePublicRequest(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'applicant_name' => ['required', 'string', 'max:255'],
            'applicant_address' => ['required', 'string', 'max:2000'],
            'organization' => ['nullable', 'string', 'max:255'],
            'telephone' => ['required', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'event_name' => ['required', 'string', 'max:255'],
            'event_type' => ['required', 'string', 'max:100'],
            'starts_at' => ['required', 'date', 'after:now'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
            'venue' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:2000'],
            'expected_attendees' => ['nullable', 'integer', 'min:1'],
            'event_description' => ['required', 'string', 'max:5000'],
            'public_safety_plan' => ['nullable', 'string', 'max:5000'],
            'special_requirements' => ['nullable', 'string', 'max:5000'],
            'piu_deployment_requested' => ['nullable', 'boolean'],
            'deployment_support_unit' => ['required_if:piu_deployment_requested,1', 'in:PIU,GD,Traffic'],
            'piu_deployment_notes' => ['nullable', 'string', 'max:3000'],
        ]);

        $validated['reference'] = 'GPF-EP-'.now()->format('Y').'-'.str_pad((string) ((EventPermit::max('id') ?? 0) + 1), 5, '0', STR_PAD_LEFT);
        $validated['piu_deployment_requested'] = $request->boolean('piu_deployment_requested');
        if (! $validated['piu_deployment_requested']) {
            $validated['deployment_support_unit'] = null;
        }
        $permit = EventPermit::create($validated);

        return redirect()
            ->route('operations.public.apply')
            ->with('permit_reference', $permit->reference)
            ->with('success', 'Your event permit request has been submitted.');
    }

    public function show(EventPermit $eventPermit): View
    {
        return view('operations.show', ['permit' => $eventPermit]);
    }

    public function commissionerReview(Request $request, EventPermit $eventPermit): RedirectResponse
    {
        $validated = $request->validate([
            'commissioner_notes' => ['required', 'string', 'max:3000'],
        ]);

        abort_unless($eventPermit->status === 'submitted', 422);
        $eventPermit->update([
            'status' => 'commissioner_review',
            'commissioner_notes' => $validated['commissioner_notes'],
            'commissioner_acknowledged_by' => $request->user()->id,
            'commissioner_acknowledged_at' => now(),
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        return back()->with('success', 'Application acknowledged by the Commissioner of Operations.');
    }

    public function forwardToAig(Request $request, EventPermit $eventPermit): RedirectResponse
    {
        $validated = $request->validate([
            'commissioner_notes' => ['nullable', 'string', 'max:3000'],
        ]);

        abort_unless($eventPermit->status === 'commissioner_review', 422);
        $eventPermit->update([
            'status' => 'aig_review',
            'commissioner_notes' => $validated['commissioner_notes'] ?? $eventPermit->commissioner_notes,
        ]);

        return back()->with('success', 'Request forwarded to AIG Operations.');
    }

    public function aigApprove(Request $request, EventPermit $eventPermit): RedirectResponse
    {
        $validated = $request->validate([
            'aig_notes' => ['required', 'string', 'max:3000'],
        ]);

        abort_unless($eventPermit->status === 'aig_review', 422);
        $eventPermit->update([
            'status' => 'aig_approved',
            'aig_notes' => $validated['aig_notes'],
            'aig_approved_by' => $request->user()->id,
            'aig_approved_at' => now(),
        ]);

        return back()->with('success', 'AIG approval recorded and application returned to the Commissioner.');
    }

    public function sendToClerk(Request $request, EventPermit $eventPermit): RedirectResponse
    {
        abort_unless($eventPermit->status === 'aig_approved', 422);
        $eventPermit->update([
            'status' => 'clerk_review',
            'sent_to_clerk_by' => $request->user()->id,
            'sent_to_clerk_at' => now(),
        ]);

        return back()->with('success', 'AIG-approved application sent to the Officer Clerk.');
    }

    public function clerkIssuePermit(Request $request, EventPermit $eventPermit): RedirectResponse
    {
        $validated = $request->validate([
            'clerk_notes' => ['nullable', 'string', 'max:3000'],
        ]);

        abort_unless($eventPermit->status === 'clerk_review', 422);
        $eventPermit->update([
            'status' => 'approved',
            'clerk_notes' => $validated['clerk_notes'] ?? null,
            'permit_number' => 'GPF-PERM-'.now()->format('Y').'-'.str_pad((string) $eventPermit->id, 5, '0', STR_PAD_LEFT),
            'approved_by' => $request->user()->id,
            'approved_at' => now(),
            'clerk_processed_by' => $request->user()->id,
            'clerk_processed_at' => now(),
        ]);

        return back()->with('success', 'Event permit issued by the Officer Clerk.');
    }

    public function reject(Request $request, EventPermit $eventPermit): RedirectResponse
    {
        $validated = $request->validate([
            'decision_reason' => ['required', 'string', 'max:3000'],
        ]);

        abort_if($eventPermit->status === 'approved', 422);
        $eventPermit->update([
            'status' => 'rejected',
            'decision_reason' => $validated['decision_reason'],
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        return back()->with('success', 'Event permit request rejected.');
    }
}
