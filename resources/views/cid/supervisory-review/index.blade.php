@extends('layouts.app')

@section('title', 'CID Supervisory Review Dashboard')
@section('breadcrumb', 'Police Operations / CID / Supervisory Review')
@section('page-title', 'CID Supervisory Review Dashboard')
@section('page-description', 'Official Gambia Police Force CID case-file review, vetting, forwarding and return workflow.')

@section('content')
<div class="space-y-6">
    @if(session('supervisory_action'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('supervisory_action') }}</div>
    @endif

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        @foreach([
            ['Awaiting My Review', $summary['awaiting'], 'bg-blue-50'],
            ['Returned to My Office', $summary['returned'], 'bg-amber-50'],
            ['Under Review', $summary['under_review'], 'bg-indigo-50'],
            ['Forwarded Cases', $summary['forwarded'], 'bg-sky-50'],
            ['Cases Awaiting Resubmission', $summary['resubmission'], 'bg-orange-50'],
            ['Completed / Disposed', $summary['completed'], 'bg-emerald-50'],
        ] as [$label, $value, $background])
            <article class="rounded-xl border border-slate-200 {{ $background }} p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ $label }}</p>
                <p class="mt-3 text-3xl font-bold text-[#10243A]">{{ number_format($value) }}</p>
            </article>
        @endforeach
    </div>

    <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <form method="GET" action="{{ route('cid.supervisory-review.dashboard') }}" class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            <input name="case_reference" value="{{ request('case_reference') }}" placeholder="Case reference" class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
            <input name="offence" value="{{ request('offence') }}" placeholder="Offence" class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
            <select name="region_id" class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm"><option value="">All regions</option>@foreach($regions as $region)<option value="{{ $region->id }}" @selected((string) request('region_id') === (string) $region->id)>{{ $region->name }}</option>@endforeach</select>
            <select name="police_station_id" class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm"><option value="">All police stations</option>@foreach($stations as $station)<option value="{{ $station->id }}" @selected((string) request('police_station_id') === (string) $station->id)>{{ $station->name }}</option>@endforeach</select>
            <select name="registering_officer_id" class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm"><option value="">All Registering Officers</option>@foreach($officers as $officer)<option value="{{ $officer->id }}" @selected((string) request('registering_officer_id') === (string) $officer->id)>{{ $officer->name }}</option>@endforeach</select>
            <select name="current_authority_id" class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm"><option value="">All current authorities</option>@foreach($officers as $officer)<option value="{{ $officer->id }}" @selected((string) request('current_authority_id') === (string) $officer->id)>{{ $officer->name }}</option>@endforeach</select>
            <input name="date_received" type="date" value="{{ request('date_received') }}" class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
            <select name="workflow_status" class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                <option value="">All workflow statuses</option>
                @foreach(['awaiting_review','under_review','returned_to_office','awaiting_resubmission','forwarded','completed','disposed'] as $status)<option value="{{ $status }}" @selected(request('workflow_status') === $status)>{{ str($status)->headline() }}</option>@endforeach
            </select>
            <button class="rounded-lg bg-[#10243A] px-5 py-2.5 text-sm font-semibold text-white">Apply Filters</button>
        </form>
    </section>

    <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[1180px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="px-4 py-3">Case reference</th><th class="px-4 py-3">Offence</th><th class="px-4 py-3">Region / Station</th><th class="px-4 py-3">Registering Officer</th><th class="px-4 py-3">Current authority</th><th class="px-4 py-3">Date received</th><th class="px-4 py-3">Stage / Status</th><th class="px-4 py-3">Action</th></tr></thead>
                <tbody class="divide-y">
                    @forelse($cases as $case)
                        <tr>
                            <td class="px-4 py-3"><p class="font-semibold text-[#10243A]">{{ $case->case_number }}</p><p class="text-xs text-slate-500">{{ $case->title }}</p></td>
                            <td class="px-4 py-3">{{ $case->category }}</td>
                            <td class="px-4 py-3">{{ $case->region?->name ?? '—' }}<br><span class="text-xs text-slate-500">{{ $case->policeStation?->name ?? '—' }}</span></td>
                            <td class="px-4 py-3">{{ $case->registeredBy?->name ?? '—' }}</td>
                            <td class="px-4 py-3">{{ $case->officialCurrentAuthority?->name ?? str($case->cid_official_stage ?? 'registering_officer')->headline() }}</td>
                            <td class="px-4 py-3">{{ $case->cid_official_received_at?->format('Y-m-d H:i') ?? '—' }}</td>
                            <td class="px-4 py-3">{{ str($case->cid_official_stage ?? 'registering_officer')->headline() }}<br><span class="text-xs text-slate-500">{{ str($case->cid_official_status ?? 'ready_for_submission')->headline() }}</span></td>
                            <td class="px-4 py-3"><a href="{{ route('cid.supervisory-review.show', $case) }}" class="inline-flex rounded-lg bg-[#10243A] px-4 py-2 text-xs font-semibold text-white">Open</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="px-4 py-10 text-center text-slate-500">No cases match the selected CID supervisory review filters.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-5">{{ $cases->links() }}</div>
    </section>
</div>
@endsection
