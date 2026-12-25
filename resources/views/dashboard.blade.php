@extends('layouts.app')

@section('title', 'Dashboard')
@section('breadcrumb', 'Dashboard')
@section('page-title', 'Command Dashboard')
@section('page-description', 'National command overview for GPF-IPIMS.')

@section('content')
    <section class="dashboard-hero relative overflow-hidden rounded-2xl p-6 text-white shadow-xl md:p-8">
        <div class="relative z-10 flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
            <div>
                <p class="text-sm font-medium text-white/70">Welcome back</p>
                <h2 class="mt-2 text-3xl font-bold">{{ auth()->user()->name }}</h2>
                <p class="mt-3 max-w-xl text-sm leading-6 text-white/75">
                    Monitor institutional activity and access the modules assigned to your role.
                </p>
            </div>
            <div class="inline-flex w-fit items-center gap-2 rounded-full border border-white/20 bg-white/10 px-4 py-2 text-xs font-semibold backdrop-blur">
                <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                System access active
            </div>
        </div>
    </section>

    @php
        $statistics = [
            ['title' => 'Registered Cases', 'value' => number_format($registeredCases), 'description' => 'Case records', 'icon' => '▤'],
            ['title' => 'Pending Investigations', 'value' => number_format($pendingInvestigations), 'description' => 'Awaiting action', 'icon' => '⌕'],
            ['title' => 'Completed Investigations', 'value' => number_format($completedInvestigations), 'description' => 'Finalized investigations', 'icon' => '✓'],
            ['title' => 'Traffic Incidents', 'value' => number_format($trafficIncidents), 'description' => 'Recorded incidents', 'icon' => '◈'],
            ['title' => 'Police Stations', 'value' => number_format($policeStations), 'description' => 'Registered stations', 'icon' => '⌂'],
        ];
    @endphp

    <div class="mt-6 grid gap-5 sm:grid-cols-2 xl:grid-cols-5">
        @foreach ($statistics as $stat)
            <article class="theme-card rounded-2xl p-5">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-sm font-medium text-slate-500">{{ $stat['title'] }}</p>
                        <p class="mt-3 text-3xl font-bold text-[#10243A]">{{ $stat['value'] }}</p>
                        <p class="mt-1 text-xs text-slate-400">{{ $stat['description'] }}</p>
                    </div>
                    <div class="theme-accent-icon flex h-11 w-11 shrink-0 items-center justify-center rounded-xl text-xl">{{ $stat['icon'] }}</div>
                </div>
            </article>
        @endforeach
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-[minmax(0,2fr)_380px]">
        <section class="theme-card rounded-2xl p-6">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <h3 class="text-lg font-bold text-[#10243A]">Institutional Overview</h3>
                    <p class="mt-1 text-sm text-slate-500">Operational and departmental activity summary.</p>
                </div>
                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-500">Live workspace</span>
            </div>
            <div class="mt-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($institutionalSummary as $label => $total)
                    <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">{{ $label }}</p>
                        <p class="mt-2 text-2xl font-bold text-[#10243A]">{{ number_format($total) }}</p>
                    </div>
                @endforeach
            </div>

            <div class="mt-5 border-t border-slate-200 pt-5">
                <h4 class="text-sm font-bold text-[#10243A]">Departmental activity</h4>
                @if (count($departmentActivity) > 0)
                    <div class="mt-3 grid gap-2 sm:grid-cols-2">
                        @foreach ($departmentActivity as $activity)
                            <div class="flex items-center justify-between rounded-lg bg-slate-50 px-3 py-3 text-sm">
                                <span class="truncate text-slate-600">{{ $activity['label'] }}</span>
                                <span class="ml-3 font-bold text-[#10243A]">{{ number_format($activity['total']) }}</span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="mt-3 rounded-lg bg-slate-50 px-3 py-3 text-sm text-slate-500">No departmental activity has been recorded.</p>
                @endif
            </div>
        </section>

        <section class="theme-card rounded-2xl p-6">
            <h3 class="text-lg font-bold text-[#10243A]">System Information</h3>
            <dl class="mt-5 space-y-3 text-sm">
                <div class="flex justify-between rounded-lg bg-slate-50 px-3 py-3"><dt class="text-slate-500">System</dt><dd class="font-semibold">GPF-IPIMS</dd></div>
                <div class="flex justify-between rounded-lg bg-slate-50 px-3 py-3"><dt class="text-slate-500">Environment</dt><dd class="font-semibold">Production</dd></div>
                <div class="flex justify-between rounded-lg bg-slate-50 px-3 py-3"><dt class="text-slate-500">Authentication</dt><dd class="font-semibold text-emerald-600">Active</dd></div>
                <div class="flex justify-between rounded-lg bg-slate-50 px-3 py-3"><dt class="text-slate-500">Access level</dt><dd class="font-semibold">Authorized</dd></div>
            </dl>
        </section>
    </div>

    <section class="theme-card mt-6 rounded-2xl p-6">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h3 class="text-lg font-bold text-[#10243A]">Registered Crimes by Region</h3>
                <p class="mt-1 text-sm text-slate-500">Distribution of registered cases across regions.</p>
            </div>
            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-500">{{ array_sum(array_column($crimeByRegion, 'total')) }} registered</span>
        </div>

        @if (count($crimeByRegion) > 0)
            <div class="mt-5 grid items-center gap-6 md:grid-cols-[minmax(260px,1fr)_minmax(220px,0.8fr)]">
                <canvas id="crime-region-chart" height="280" aria-label="Pie chart of registered crimes by region"></canvas>
                <div class="space-y-2">
                    @foreach ($crimeByRegion as $index => $region)
                        <div class="flex items-center justify-between gap-3 rounded-lg bg-slate-50 px-3 py-2 text-sm">
                            <span class="flex min-w-0 items-center gap-2">
                                <span class="h-3 w-3 shrink-0 rounded-full" data-region-color="{{ $index }}"></span>
                                <span class="truncate text-slate-600">{{ $region['name'] }}</span>
                            </span>
                            <span class="font-bold text-[#10243A]">{{ number_format($region['total']) }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @else
            <p class="mt-5 rounded-lg bg-slate-50 px-4 py-8 text-center text-sm text-slate-500">No region-linked crimes have been registered.</p>
        @endif
    </section>

    @if (count($crimeByRegion) > 0)
        @push('scripts')
            <script>
                (() => {
                    const labels = @json(array_column($crimeByRegion, 'name'));
                    const values = @json(array_column($crimeByRegion, 'total'));
                    const colors = ['#10243a', '#c49a45', '#2563eb', '#059669', '#dc2626', '#7c3aed', '#0891b2', '#ea580c', '#65a30d', '#db2777'];
                    const canvas = document.getElementById('crime-region-chart');
                    if (!canvas) return;

                    const context = canvas.getContext('2d');
                    const size = Math.min(canvas.clientWidth || 420, 420);
                    const dpr = window.devicePixelRatio || 1;
                    canvas.width = size * dpr;
                    canvas.height = size * dpr;
                    context.scale(dpr, dpr);

                    const total = values.reduce((sum, value) => sum + value, 0);
                    const centerX = size / 2;
                    const centerY = size / 2;
                    const radius = size * 0.42;
                    let startAngle = -Math.PI / 2;

                    values.forEach((value, index) => {
                        const slice = (value / total) * Math.PI * 2;
                        context.beginPath();
                        context.moveTo(centerX, centerY);
                        context.arc(centerX, centerY, radius, startAngle, startAngle + slice);
                        context.closePath();
                        context.fillStyle = colors[index % colors.length];
                        context.fill();

                        if (value / total >= 0.06) {
                            const angle = startAngle + slice / 2;
                            context.fillStyle = '#ffffff';
                            context.font = '600 12px sans-serif';
                            context.textAlign = 'center';
                            context.textBaseline = 'middle';
                            context.fillText(`${Math.round((value / total) * 100)}%`, centerX + Math.cos(angle) * radius * 0.65, centerY + Math.sin(angle) * radius * 0.65);
                        }

                        startAngle += slice;
                    });

                    document.querySelectorAll('[data-region-color]').forEach((element) => {
                        element.style.backgroundColor = colors[Number(element.dataset.regionColor) % colors.length];
                    });

                    canvas.title = labels.map((label, index) => `${label}: ${values[index]}`).join('\n');
                })();
            </script>
        @endpush
    @endif
@endsection
