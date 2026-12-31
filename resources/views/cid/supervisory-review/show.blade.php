@extends('layouts.app')

@section('title', 'CID Official Case-File Review')
@section('breadcrumb', 'Police Operations / CID / Supervisory Review')
@section('page-title', $case->case_number)
@section('page-description', $case->title)

@section('content')
<div class="space-y-6">
    @if(session('supervisory_action'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('supervisory_action') }}</div>
    @endif
    <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div><h2 class="text-lg font-bold text-[#10243A]">Official CID Case-File Review</h2><p class="mt-2 text-sm text-slate-500">Registering Officer → In-Charge → Second-in-Command → O/C → CMC → Prosecutions / AIG of Crime.</p></div>
            <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-900">{{ str($case->cid_official_stage ?? 'registering_officer')->headline() }} · {{ str($case->cid_official_status ?? 'ready_for_submission')->headline() }}</span>
        </div>
        <div class="mt-5 grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            <p><b>Case reference:</b> {{ $case->case_number }}</p>
            <p><b>Offence:</b> {{ $case->category }}</p>
            <p><b>Police station:</b> {{ $case->policeStation?->name ?? '—' }}</p>
            <p><b>Region:</b> {{ $case->region?->name ?? '—' }}</p>
            <p><b>Registering Officer:</b> {{ $case->registeredBy?->name ?? '—' }}</p>
            <p><b>Current authority:</b> {{ $case->officialCurrentAuthority?->name ?? '—' }}</p>
            <p><b>Submitted version:</b> {{ $submission?->submission_reference ?? 'Not submitted' }}</p>
            <p><b>Received:</b> {{ $case->cid_official_received_at?->format('Y-m-d H:i') ?? '—' }}</p>
        </div>
        @if($submission)
            <a href="{{ route('cid.submissions.case-file.pdf', $submission) }}" target="_blank" class="mt-5 inline-flex rounded-lg border border-[#10243A] px-4 py-2 text-xs font-semibold text-[#10243A]">Download Submitted Version PDF</a>
        @endif
    </section>

    @if($case->cid_official_stage === null || ($case->cid_official_stage === 'registering_officer' && $case->cid_official_status === 'awaiting_resubmission'))
        <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-bold text-[#10243A]">{{ $case->cid_official_stage ? 'Correct and Resubmit Case File' : 'Submit Case File to In-Charge' }}</h2>
            <form method="POST" action="{{ route('cid.supervisory-review.submit', $case) }}" class="mt-5 grid gap-4 md:grid-cols-2">
                @csrf
                <select name="receiving_authority_id" required class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm"><option value="">Select receiving In-Charge</option>@foreach($officers as $officer)<option value="{{ $officer->id }}">{{ $officer->name }} — {{ $officer->email }}</option>@endforeach</select>
                <label class="flex items-start gap-3 text-sm text-slate-700 md:col-span-2"><input type="checkbox" name="submission_confirmed" value="1" required class="mt-1"><span>I confirm this immutable case-file version is ready for In-Charge review.</span></label>
                <div class="md:col-span-2 flex justify-end"><button class="rounded-lg bg-[#10243A] px-5 py-3 text-sm font-semibold text-white">{{ $case->cid_official_stage ? 'Resubmit Corrected File' : 'Submit to In-Charge' }}</button></div>
            </form>
        </section>
    @endif

    @if($case->cid_official_current_authority_id === auth()->id() && in_array($case->cid_official_status, ['awaiting_review', 'forwarded', 'returned_to_office'], true))
        <form method="POST" action="{{ route('cid.supervisory-review.start', $case) }}" class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">@csrf<button class="rounded-lg bg-[#10243A] px-5 py-3 text-sm font-semibold text-white">Start Review</button></form>
    @endif

    @if($case->cid_official_current_authority_id === auth()->id() && $case->cid_official_status === 'under_review')
        <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-bold text-[#10243A]">Review Decision</h2>
            <form method="POST" action="{{ route('cid.supervisory-review.decision', $case) }}" class="mt-5 grid gap-4 md:grid-cols-2">
                @csrf
                <select name="decision" required class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm"><option value="">Select decision</option><option value="forward">Forward</option><option value="return">Return</option></select>
                <select name="next_receiving_authority" class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                    <option value="">Next authority (required for O/C or CMC forwarding)</option>
                    @if($case->cid_official_stage === 'o_c')<option value="cmc">CMC</option><option value="prosecutions">Prosecutions</option>@endif
                    @if($case->cid_official_stage === 'cmc')<option value="prosecutions">Prosecutions</option><option value="aig_of_crime">AIG of Crime</option>@endif
                </select>
                <select name="next_receiving_officer_id" class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm"><option value="">Select next receiving officer</option>@foreach($officers as $officer)<option value="{{ $officer->id }}">{{ $officer->name }} — {{ $officer->email }}</option>@endforeach</select>
                <textarea name="comments" required rows="5" placeholder="Review comments" class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm md:col-span-2"></textarea>
                <textarea name="reason_for_return" rows="4" placeholder="Reason for return (required when returning)" class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm md:col-span-2"></textarea>
                <div class="md:col-span-2 flex justify-end"><button class="rounded-lg bg-[#10243A] px-5 py-3 text-sm font-semibold text-white">Record Decision</button></div>
            </form>
        </section>
    @endif

    <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-bold text-[#10243A]">Permanent Case-File Review History</h2>
        @forelse($history as $entry)
            <article class="mt-4 rounded-lg border border-slate-200 p-4 text-sm">
                <p><b>{{ str($entry->action_type)->headline() }}</b> · {{ $entry->action_at?->format('Y-m-d H:i') ?? '—' }} · {{ $entry->reviewingOfficer?->name ?? 'System' }} · {{ str($entry->reviewing_designation)->headline() }}</p>
                <p class="mt-1">{{ str($entry->previous_workflow_stage)->headline() }} → {{ str($entry->new_workflow_stage)->headline() }}</p>
                @if($entry->comments)<p class="mt-2">{{ $entry->comments }}</p>@endif
                @if($entry->reason_for_return)<p class="mt-2"><b>Reason for return:</b> {{ $entry->reason_for_return }}</p>@endif
                @if($entry->next_receiving_authority)<p class="mt-2"><b>Next receiving authority:</b> {{ str($entry->next_receiving_authority)->headline() }}</p>@endif
            </article>
        @empty
            <p class="mt-4 text-sm text-slate-500">No official review history has been recorded.</p>
        @endforelse
    </section>
</div>
@endsection
