@extends('layouts.app')

@section('title', 'Event Permit '.$permit->reference)
@section('breadcrumb', 'Operations / '.$permit->reference)
@section('page-title', $permit->event_name)
@section('page-description', 'Event permit application for Operations review.')

@section('content')
    <style>
        .permit-print { display: none; }
        @media print {
            @page { size: A4 portrait; margin: 12mm; }
            body * { visibility: hidden !important; }
            .permit-print, .permit-print * { visibility: visible !important; }
            .permit-print {
                display: block !important;
                position: absolute;
                inset: 0 0 auto 0;
                width: 186mm;
                min-height: 273mm;
                margin: 0 auto;
                color: #172033;
            }
            .no-print { display: none !important; }
        }
    </style>

    <div class="no-print mb-5 flex justify-end">
        <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 rounded-lg bg-[#10243A] px-4 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-[#1A3557]">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M6 9V2h12v7M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><path d="M6 14h12v8H6z"/></svg>
            Print Permit
        </button>
    </div>

    @if (session('success'))
        <div class="mb-5 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900">{{ session('success') }}</div>
    @endif

    <div class="no-print grid gap-6 lg:grid-cols-3">
        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm lg:col-span-2">
            <div class="border-b border-slate-200 bg-linear-to-r from-[#10243A] to-[#1B456E] px-6 py-5 text-white">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-sky-200">Event permit application</p>
                <h2 class="mt-1 text-xl font-bold">{{ $permit->event_name }}</h2>
            </div>
            <div class="p-6">
                <div class="grid gap-px overflow-hidden rounded-lg border border-slate-200 bg-slate-200 md:grid-cols-2">
                    <div class="bg-white p-4"><p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Reference</p><p class="mt-1 font-semibold">{{ $permit->reference }}</p></div>
                    <div class="bg-white p-4"><p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Status</p><p class="mt-1 font-semibold text-emerald-700">{{ ucwords(str_replace('_', ' ', $permit->status)) }}</p></div>
                    <div class="bg-white p-4"><p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Applicant</p><p class="mt-1">{{ $permit->applicant_name }}{{ $permit->organization ? ' · '.$permit->organization : '' }}</p></div>
                    <div class="bg-white p-4"><p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Applicant address</p><p class="mt-1 whitespace-pre-line">{{ $permit->applicant_address ?: 'Not provided' }}</p></div>
                    <div class="bg-white p-4"><p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Contact</p><p class="mt-1">{{ $permit->telephone }}{{ $permit->email ? ' · '.$permit->email : '' }}</p></div>
                    <div class="bg-white p-4"><p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Date and time</p><p class="mt-1">{{ $permit->starts_at->format('d M Y, H:i') }} — {{ $permit->ends_at->format('d M Y, H:i') }}</p></div>
                    <div class="bg-white p-4"><p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Venue / attendees</p><p class="mt-1">{{ $permit->venue }} · {{ $permit->expected_attendees ?: 'Not stated' }}</p></div>
                </div>
                <div class="mt-6 grid gap-5 text-sm md:grid-cols-2">
                    <div class="rounded-lg border border-slate-200 p-4"><p class="font-semibold">Address / route</p><p class="mt-2 whitespace-pre-line text-slate-600">{{ $permit->address }}</p></div>
                    <div class="rounded-lg border border-slate-200 p-4"><p class="font-semibold">Event description</p><p class="mt-2 whitespace-pre-line text-slate-600">{{ $permit->event_description }}</p></div>
                    <div class="rounded-lg border border-slate-200 p-4"><p class="font-semibold">Public safety plan</p><p class="mt-2 whitespace-pre-line text-slate-600">{{ $permit->public_safety_plan ?: 'Not provided' }}</p></div>
                    <div class="rounded-lg border border-slate-200 p-4"><p class="font-semibold">Special requirements</p><p class="mt-2 whitespace-pre-line text-slate-600">{{ $permit->special_requirements ?: 'None stated' }}</p></div>
                    <div class="rounded-lg border border-slate-200 p-4 md:col-span-2"><p class="font-semibold">Deployment Support</p><p class="mt-2 text-slate-600">{{ $permit->piu_deployment_requested ? 'Requested · '.$permit->deployment_support_unit : 'Not requested' }}{{ $permit->piu_deployment_notes ? ' · '.$permit->piu_deployment_notes : '' }}</p></div>
                </div>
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

    <article class="permit-print" style="font-family: Arial, Helvetica, sans-serif;">
        <header style="display:flex; align-items:center; gap:16px; border-bottom:3px solid #C49A45; padding-bottom:12px;">
            <img src="{{ asset('images/gpf-logo.webp') }}" alt="GPF crest" style="width:66px;height:66px;object-fit:contain;">
            <div style="flex:1;text-align:center;">
                <div style="font-size:19px;font-weight:700;letter-spacing:1px;">THE GAMBIA POLICE FORCE</div>
                <div style="margin-top:4px;font-size:12px;color:#526078;">OPERATIONS DIRECTORATE · EVENT PERMIT</div>
            </div>
            <div style="width:66px;"></div>
        </header>
        <div style="margin:28px 0 20px;text-align:center;">
            <div style="font-size:11px;letter-spacing:3px;color:#C49A45;font-weight:700;">OFFICIAL EVENT PERMIT</div>
            <h1 style="margin:8px 0 0;font-size:24px;text-transform:uppercase;">{{ $permit->event_name }}</h1>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;border:1px solid #CBD5E1;">
            <div style="padding:10px;border-right:1px solid #CBD5E1;border-bottom:1px solid #CBD5E1;"><small>REFERENCE</small><br><strong>{{ $permit->reference }}</strong></div>
            <div style="padding:10px;border-bottom:1px solid #CBD5E1;"><small>PERMIT NUMBER</small><br><strong>{{ $permit->permit_number ?: 'Pending issuance' }}</strong></div>
            <div style="padding:10px;border-right:1px solid #CBD5E1;border-bottom:1px solid #CBD5E1;"><small>APPLICANT</small><br><strong>{{ $permit->applicant_name }}</strong></div>
            <div style="padding:10px;border-bottom:1px solid #CBD5E1;"><small>ORGANIZATION</small><br><strong>{{ $permit->organization ?: 'Not stated' }}</strong></div>
            <div style="padding:10px;border-right:1px solid #CBD5E1;border-bottom:1px solid #CBD5E1;"><small>APPLICANT ADDRESS</small><br><strong>{{ $permit->applicant_address ?: 'Not provided' }}</strong></div>
            <div style="padding:10px;border-bottom:1px solid #CBD5E1;"><small>CONTACT</small><br><strong>{{ $permit->telephone }}{{ $permit->email ? ' · '.$permit->email : '' }}</strong></div>
            <div style="padding:10px;border-right:1px solid #CBD5E1;"><small>DATE AND TIME</small><br><strong>{{ $permit->starts_at->format('d M Y, H:i') }} — {{ $permit->ends_at->format('d M Y, H:i') }}</strong></div>
            <div style="padding:10px;"><small>VENUE / ATTENDEES</small><br><strong>{{ $permit->venue }} · {{ $permit->expected_attendees ?: 'Not stated' }}</strong></div>
        </div>
        <div style="margin-top:18px;font-size:11px;">
            <div style="margin-bottom:12px;"><strong style="display:block;border-bottom:1px solid #CBD5E1;padding-bottom:4px;">ADDRESS / ROUTE</strong><p style="margin:6px 0 0;">{{ $permit->address }}</p></div>
            <div style="margin-bottom:12px;"><strong style="display:block;border-bottom:1px solid #CBD5E1;padding-bottom:4px;">EVENT DESCRIPTION</strong><p style="margin:6px 0 0;">{{ $permit->event_description }}</p></div>
            <div style="margin-bottom:12px;"><strong style="display:block;border-bottom:1px solid #CBD5E1;padding-bottom:4px;">PUBLIC SAFETY PLAN</strong><p style="margin:6px 0 0;">{{ $permit->public_safety_plan ?: 'Not provided' }}</p></div>
            <div style="margin-bottom:12px;"><strong style="display:block;border-bottom:1px solid #CBD5E1;padding-bottom:4px;">SPECIAL REQUIREMENTS</strong><p style="margin:6px 0 0;">{{ $permit->special_requirements ?: 'None stated' }}</p></div>
            <div style="margin-bottom:12px;"><strong style="display:block;border-bottom:1px solid #CBD5E1;padding-bottom:4px;">DEPLOYMENT SUPPORT</strong><p style="margin:6px 0 0;">{{ $permit->piu_deployment_requested ? 'Requested · '.$permit->deployment_support_unit : 'Not requested' }}{{ $permit->piu_deployment_notes ? ' · '.$permit->piu_deployment_notes : '' }}</p></div>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:28px;margin-top:36px;text-align:center;font-size:11px;">
            <div><div style="border-top:1px solid #172033;padding-top:5px;">AUTHORIZED OFFICER</div></div>
            <div><div style="border-top:1px solid #172033;padding-top:5px;">COMMISSIONER OF POLICE / DESIGNATE</div></div>
        </div>
    </article>
@endsection
