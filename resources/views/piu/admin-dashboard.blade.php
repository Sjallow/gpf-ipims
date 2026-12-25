@extends('layouts.app')

@section('title', 'PIU Admin Dashboard')
@section('breadcrumb', 'PIU Headquarters / Admin Dashboard')
@section('page-title', 'PIU Admin Dashboard')
@section('page-description', 'Command overview for the Police Intervention Unit.')

@section('content')
    <section class="dashboard-hero rounded-2xl p-6 text-white shadow-xl md:p-8">
        <p class="text-sm font-medium text-white/70">Police Intervention Unit</p>
        <div class="mt-2 flex flex-wrap items-end justify-between gap-4">
            <h2 class="text-3xl font-bold">Command overview</h2>
            <span class="rounded-full border border-white/20 bg-white/10 px-4 py-2 text-xs font-semibold">HQ operations</span>
        </div>
    </section>

    <div class="mt-6 grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ([
            ['Active deployments', '—', '◎'],
            ['Personnel on duty', '—', '♙'],
            ['Open operations', '—', '▤'],
            ['Pending reports', '—', '▧'],
        ] as [$title, $value, $icon])
            <article class="theme-card rounded-2xl p-5">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-sm font-medium text-slate-500">{{ $title }}</p>
                        <p class="mt-3 text-3xl font-bold text-[#10243A]">{{ $value }}</p>
                    </div>
                    <div class="theme-accent-icon flex h-11 w-11 items-center justify-center rounded-xl text-xl">{{ $icon }}</div>
                </div>
            </article>
        @endforeach
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-2">
        <section class="theme-card rounded-2xl p-6">
            <h2 class="text-lg font-bold text-[#10243A]">Command priorities</h2>
            <p class="mt-2 text-sm text-slate-500">Operational priorities and command directives.</p>
            <div class="mt-5 flex min-h-52 items-center justify-center rounded-xl border border-dashed border-slate-300 bg-slate-50/70 text-sm text-slate-400">
                No priority updates
            </div>
        </section>
        <section class="theme-card rounded-2xl p-6">
            <h2 class="text-lg font-bold text-[#10243A]">Unit readiness</h2>
            <p class="mt-2 text-sm text-slate-500">ACU, TSU and PIU Base readiness summaries.</p>
            <div class="mt-5 grid gap-3 sm:grid-cols-3">
                @foreach (['ACU', 'TSU', 'PIU Base'] as $unit)
                    <div class="rounded-xl bg-slate-50 p-4 text-center">
                        <p class="font-bold text-[#10243A]">{{ $unit }}</p>
                        <p class="mt-2 text-xs text-slate-400">Readiness —</p>
                    </div>
                @endforeach
            </div>
        </section>
    </div>
@endsection
