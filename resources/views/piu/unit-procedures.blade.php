@extends('layouts.app')

@section('title', $title)
@section('breadcrumb', 'PIU Headquarters / '.$title)
@section('page-title', $title)
@section('page-description', $description)

@section('content')
    <div class="grid gap-6 xl:grid-cols-2">
        <section class="theme-card rounded-2xl p-6">
            <p class="text-xs font-semibold uppercase tracking-wide text-[#C49A45]">Unit operations</p>
            <h2 class="mt-2 text-lg font-bold text-[#10243A]">{{ $operationLabel }}</h2>
            <ol class="mt-5 space-y-4">
                @foreach ($operationSteps as $index => $step)
                    <li class="flex gap-3 text-sm text-slate-700">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#10243A] text-xs font-bold text-white">{{ $index + 1 }}</span>
                        <span class="pt-1">{{ $step }}</span>
                    </li>
                @endforeach
            </ol>
        </section>

        <section class="theme-card rounded-2xl p-6">
            <p class="text-xs font-semibold uppercase tracking-wide text-[#C49A45]">Patrol</p>
            <h2 class="mt-2 text-lg font-bold text-[#10243A]">{{ $patrolLabel }}</h2>
            <ol class="mt-5 space-y-4">
                @foreach ($patrolSteps as $index => $step)
                    <li class="flex gap-3 text-sm text-slate-700">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-emerald-700 text-xs font-bold text-white">{{ $index + 1 }}</span>
                        <span class="pt-1">{{ $step }}</span>
                    </li>
                @endforeach
            </ol>
        </section>
    </div>

    <section class="theme-card mt-6 rounded-2xl p-6">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-[#C49A45]">Charge office</p>
                <h2 class="mt-2 text-lg font-bold text-[#10243A]">Charge Office Procedures</h2>
                <p class="mt-1 text-sm text-slate-500">Shared reporting and handover procedure for incidents handled by {{ $title }}.</p>
            </div>
            @if (auth()->user()->hasPermission('charge_office.view'))
                <a href="{{ route('admin.charge-office.index') }}" class="rounded-lg bg-[#10243A] px-4 py-2.5 text-sm font-semibold text-white">Open Charge Office</a>
            @endif
        </div>

        <ol class="mt-5 grid gap-4 md:grid-cols-2">
            <li class="rounded-xl border border-slate-200 p-4 text-sm"><span class="font-bold text-[#10243A]">1. Initial report:</span> Record the complainant, incident location/time, witnesses and a factual occurrence summary.</li>
            <li class="rounded-xl border border-slate-200 p-4 text-sm"><span class="font-bold text-[#10243A]">2. Station selection:</span> Send or hand over the report to the appropriate registered police station/Charge Office.</li>
            <li class="rounded-xl border border-slate-200 p-4 text-sm"><span class="font-bold text-[#10243A]">3. OB registration:</span> Confirm the station occurrence entry and obtain the official OB/reference number.</li>
            <li class="rounded-xl border border-slate-200 p-4 text-sm"><span class="font-bold text-[#10243A]">4. Case/evidence handover:</span> Document exhibits, custody status, persons in custody and receiving officer details.</li>
            <li class="rounded-xl border border-slate-200 p-4 text-sm"><span class="font-bold text-[#10243A]">5. Supervisory review:</span> Escalate incomplete, serious or urgent matters to the appropriate supervisor and command channel.</li>
            <li class="rounded-xl border border-slate-200 p-4 text-sm"><span class="font-bold text-[#10243A]">6. Handover closeout:</span> Record acknowledgements, outstanding actions and relevant follow-up responsibilities.</li>
        </ol>
        <p class="mt-4 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-xs text-amber-900">Procedures shown are operational guidance and must be used with current approved GPF policy, legal authority and local SOPs.</p>
    </section>
@endsection
