@extends('layouts.app')

@section('title', 'Event Permit '.$permit->reference)
@section('breadcrumb', 'Operations / '.$permit->reference)
@section('page-title', $permit->event_name)
@section('page-description', 'Event permit application for Operations review.')

@section('content')
    @if (session('success'))
        <div class="mb-5 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900">{{ session('success') }}</div>
    @endif

    <div class="grid gap-6 lg:grid-cols-3">
        <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm lg:col-span-2">
            <div class="grid gap-5 md:grid-cols-2">
                <div><p class="text-xs uppercase text-slate-500">Reference</p><p class="mt-1 font-semibold">{{ $permit->reference }}</p></div>
                <div><p class="text-xs uppercase text-slate-500">Status</p><p class="mt-1 font-semibold">{{ ucwords(str_replace('_', ' ', $permit->status)) }}</p></div>
                <div><p class="text-xs uppercase text-slate-500">Applicant</p><p class="mt-1">{{ $permit->applicant_name }}{{ $permit->organization ? ' · '.$permit->organization : '' }}</p></div>
                <div><p class="text-xs uppercase text-slate-500">Contact</p><p class="mt-1">{{ $permit->telephone }}{{ $permit->email ? ' · '.$permit->email : '' }}</p></div>
                <div><p class="text-xs uppercase text-slate-500">Date and time</p><p class="mt-1">{{ $permit->starts_at->format('d M Y, H:i') }} — {{ $permit->ends_at->format('d M Y, H:i') }}</p></div>
                <div><p class="text-xs uppercase text-slate-500">Venue / attendees</p><p class="mt-1">{{ $permit->venue }} · {{ $permit->expected_attendees ?: 'Not stated' }}</p></div>
            </div>
            <div class="mt-6 space-y-4 text-sm">
                <div><p class="font-semibold">Address / route</p><p class="mt-1 whitespace-pre-line text-slate-600">{{ $permit->address }}</p></div>
                <div><p class="font-semibold">Event description</p><p class="mt-1 whitespace-pre-line text-slate-600">{{ $permit->event_description }}</p></div>
                <div><p class="font-semibold">Public safety plan</p><p class="mt-1 whitespace-pre-line text-slate-600">{{ $permit->public_safety_plan ?: 'Not provided' }}</p></div>
                <div><p class="font-semibold">Special requirements</p><p class="mt-1 whitespace-pre-line text-slate-600">{{ $permit->special_requirements ?: 'None stated' }}</p></div>
                <div><p class="font-semibold">PIU deployment</p><p class="mt-1 text-slate-600">{{ $permit->piu_deployment_requested ? 'Requested' : 'Not requested' }}{{ $permit->piu_deployment_notes ? ' · '.$permit->piu_deployment_notes : '' }}</p></div>
            </div>
        </section>

        <aside class="space-y-5">
            @if ($permit->permit_number)
                <section class="rounded-xl border border-emerald-200 bg-emerald-50 p-5"><p class="text-xs font-semibold uppercase text-emerald-700">Issued permit</p><p class="mt-2 text-lg font-bold">{{ $permit->permit_number }}</p></section>
            @endif
            @if (auth()->user()->hasPermission('operations.review'))
                @if ($permit->status === 'submitted')
                    <form method="POST" action="{{ route('operations.event-permits.commissioner-review', $permit) }}" class="rounded-xl border border-slate-200 bg-white p-5">
                        @csrf<textarea name="commissioner_notes" required rows="4" placeholder="Commissioner acknowledgement and review notes" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea>
                        <button class="mt-3 w-full rounded-lg bg-[#10243A] px-4 py-2 text-sm font-bold text-white">Acknowledge application</button>
                    </form>
                @endif
                @if ($permit->status === 'commissioner_review')
                    <form method="POST" action="{{ route('operations.event-permits.forward-to-aig', $permit) }}" class="rounded-xl border border-slate-200 bg-white p-5">
                        @csrf<textarea name="commissioner_notes" rows="3" placeholder="Recommendation for AIG Operations" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea>
                        <button class="mt-3 w-full rounded-lg border border-[#C49A45] px-4 py-2 text-sm font-bold text-[#10243A]">Forward to AIG Operations</button>
                    </form>
                @endif
                @if ($permit->status === 'aig_approved')
                    <form method="POST" action="{{ route('operations.event-permits.send-to-clerk', $permit) }}" class="rounded-xl border border-slate-200 bg-white p-5">
                        @csrf
                        <p class="text-sm text-slate-600">AIG approval has been returned to the Commissioner.</p>
                        <button class="mt-3 w-full rounded-lg border border-[#C49A45] px-4 py-2 text-sm font-bold text-[#10243A]">Send to Officer Clerk</button>
                    </form>
                @endif
            @endif
            @if (auth()->user()->hasPermission('operations.approve') && $permit->status === 'aig_review')
                <form method="POST" action="{{ route('operations.event-permits.aig-approve', $permit) }}" class="rounded-xl border border-slate-200 bg-white p-5">
                    @csrf<textarea name="aig_notes" required rows="3" placeholder="AIG Operations approval notes" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea>
                    <button class="mt-3 w-full rounded-lg bg-emerald-700 px-4 py-2 text-sm font-bold text-white">Approve and return to Commissioner</button>
                </form>
            @endif
            @if (auth()->user()->hasPermission('operations.clerk') && $permit->status === 'clerk_review')
                <form method="POST" action="{{ route('operations.event-permits.clerk-issue-permit', $permit) }}" class="rounded-xl border border-slate-200 bg-white p-5">
                    @csrf<textarea name="clerk_notes" rows="3" placeholder="Officer Clerk processing notes" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea>
                    <button class="mt-3 w-full rounded-lg bg-emerald-700 px-4 py-2 text-sm font-bold text-white">Issue event permit</button>
                </form>
            @endif
            @if (auth()->user()->hasPermission('operations.manage'))
                @if ($permit->status !== 'approved')
                    <form method="POST" action="{{ route('operations.event-permits.reject', $permit) }}" class="rounded-xl border border-red-200 bg-white p-5">
                        @csrf<textarea name="decision_reason" required rows="3" placeholder="Reason for rejection" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea>
                        <button class="mt-3 w-full rounded-lg bg-red-700 px-4 py-2 text-sm font-bold text-white">Reject request</button>
                    </form>
                @endif
            @endif
        </aside>
    </div>
@endsection
