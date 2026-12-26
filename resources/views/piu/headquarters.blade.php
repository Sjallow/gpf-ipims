@extends('layouts.app')

@section('title', 'Police Intervention Unit Headquarters')
@section('breadcrumb', 'Police Operations / PIU Headquarters')
@section('page-title', 'Police Intervention Unit Headquarters')
@section('page-description', 'Command, administration and operational support for the Police Intervention Unit.')

@section('content')
    @if (session('piu_action'))
        <div class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900">
            {{ session('piu_action') }}
        </div>
    @endif

    <section class="theme-card mb-6 rounded-2xl p-6">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <h2 class="text-lg font-bold text-[#10243A]">24-hour company duty</h2>
                <p class="mt-1 text-sm text-slate-500">Companies exchange duty every 24 hours. VIP Company covers VIP protection; Alpha Company covers daily piquet and guard-post duties.</p>
            </div>
            @if (auth()->user()->hasPermission('piu.manage'))
                <form method="POST" action="{{ route('piu.duty-exchange') }}" class="flex items-end gap-3">
                    @csrf
                    <div>
                        <label for="handover_notes" class="mb-1 block text-xs font-semibold text-slate-600">Handover notes</label>
                        <input id="handover_notes" name="handover_notes" maxlength="2000" class="w-72 max-w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" placeholder="Optional notes">
                    </div>
                    <button type="submit" class="rounded-lg bg-[#10243A] px-4 py-2.5 text-sm font-semibold text-white">Exchange duty</button>
                </form>
            @endif
        </div>

        <div class="mt-5 rounded-xl border border-slate-200 bg-slate-50 p-4">
            @if ($currentDuty)
                <p class="text-xs font-semibold uppercase tracking-wide text-emerald-700">Currently on duty</p>
                <p class="mt-1 text-xl font-bold text-[#10243A]">{{ $currentDuty->company->name }}</p>
                <p class="mt-1 text-sm text-slate-600">{{ $currentDuty->duty_type }}</p>
                <p class="mt-2 text-xs text-slate-500">Started {{ $currentDuty->starts_at->format('d M Y H:i') }} · Ends {{ $currentDuty->ends_at->format('d M Y H:i') }}</p>
            @else
                <p class="text-sm text-slate-500">No company is currently on duty. A PIU commander can start the 24-hour rotation.</p>
            @endif
        </div>
    </section>

    <section class="theme-card mb-6 rounded-2xl p-6">
        <h2 class="text-lg font-bold text-[#10243A]">PIU Companies</h2>
        <div class="mt-5 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($companies as $company)
                <article class="rounded-xl border border-slate-200 p-5">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-[#C49A45]">{{ $company->code }}</p>
                            <h3 class="mt-1 font-bold text-[#10243A]">{{ $company->name }}</h3>
                        </div>
                        <span class="rounded-full bg-emerald-50 px-2 py-1 text-xs font-semibold text-emerald-700">Active</span>
                    </div>
                    <p class="mt-3 text-sm text-slate-500">{{ $company->description }}</p>
                </article>
            @endforeach
        </div>
    </section>

    @if ($dutyHistory->isNotEmpty())
        <section class="theme-card mb-6 rounded-2xl p-6">
            <h2 class="text-lg font-bold text-[#10243A]">Duty exchange history</h2>
            <div class="mt-4 divide-y divide-slate-100">
                @foreach ($dutyHistory as $period)
                    <div class="flex flex-wrap items-center justify-between gap-3 py-3 text-sm">
                        <div>
                            <p class="font-semibold text-[#10243A]">{{ $period->company->name }}</p>
                            <p class="text-xs text-slate-500">{{ $period->duty_type }} · {{ $period->starts_at->format('d M Y H:i') }}–{{ $period->ends_at->format('d M Y H:i') }}</p>
                        </div>
                        <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600">{{ str($period->status)->headline() }}</span>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
        @if (auth()->user()->hasPermission('piu.dashboard.view'))
            <a href="{{ route('piu.admin-dashboard') }}" class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm hover:border-[#C49A45]">
                <p class="text-sm font-semibold text-[#C49A45]">Command</p>
                <h2 class="mt-2 text-lg font-bold text-[#10243A]">Admin Dashboard</h2>
                <p class="mt-2 text-sm text-slate-500">Command overview, workforce status and operational priorities.</p>
            </a>
        @endif

        @if (auth()->user()->hasPermission('piu.clerk.view'))
            <a href="{{ route('piu.clerk-office') }}" class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm hover:border-[#C49A45]">
                <p class="text-sm font-semibold text-[#C49A45]">Administration</p>
                <h2 class="mt-2 text-lg font-bold text-[#10243A]">Clerk Office</h2>
                <p class="mt-2 text-sm text-slate-500">Correspondence, records and administrative coordination.</p>
            </a>
        @endif

        @if (auth()->user()->hasPermission('piu.acu.view'))
            <a href="{{ route('piu.acu') }}" class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm hover:border-[#C49A45]">
                <p class="text-sm font-semibold text-[#C49A45]">Unit</p>
                <h2 class="mt-2 text-lg font-bold text-[#10243A]">AntiCrime Unit (ACU)</h2>
            </a>
        @endif

        @if (auth()->user()->hasPermission('piu.medic_center.view'))
            <a href="{{ route('piu.medic-center') }}" class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm hover:border-[#C49A45]">
                <p class="text-sm font-semibold text-[#C49A45]">Support</p>
                <h2 class="mt-2 text-lg font-bold text-[#10243A]">Medic Center</h2>
                <p class="mt-2 text-sm text-slate-500">Medical support and personnel care.</p>
            </a>
        @endif

        @if (auth()->user()->hasPermission('piu.armory.view'))
            <a href="{{ route('piu.armory') }}" class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm hover:border-[#C49A45]">
                <p class="text-sm font-semibold text-[#C49A45]">Support</p>
                <h2 class="mt-2 text-lg font-bold text-[#10243A]">Armory</h2>
                <p class="mt-2 text-sm text-slate-500">Arms inventory and custody records.</p>
            </a>
        @endif

        @if (auth()->user()->hasPermission('piu.logistic_store.view'))
            <a href="{{ route('piu.logistic-store') }}" class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm hover:border-[#C49A45]">
                <p class="text-sm font-semibold text-[#C49A45]">Support</p>
                <h2 class="mt-2 text-lg font-bold text-[#10243A]">Logistic Store</h2>
                <p class="mt-2 text-sm text-slate-500">Supplies, equipment and logistics records.</p>
            </a>
        @endif
    </div>
@endsection
