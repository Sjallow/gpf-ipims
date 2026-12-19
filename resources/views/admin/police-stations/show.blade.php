@extends('layouts.app')

@section('breadcrumb', 'Police Stations')
@section('page-title', 'Police Station Details')
@section('page-description', 'View registered police station information.')

@section('content')

<div class="mx-auto max-w-5xl space-y-6">

    <div class="flex flex-wrap justify-between gap-3">
        <a href="{{ route('admin.police-stations.index') }}"
           class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">
            ← Back to Police Stations
        </a>

        @if (auth()->user()->hasPermission('stations.update'))
            <a href="{{ route('admin.police-stations.edit', $policeStation) }}"
               class="rounded-lg bg-[#10243A] px-5 py-2 text-sm font-semibold text-white hover:bg-[#1b3857]">
                Edit Station
            </a>
        @endif
    </div>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 bg-slate-50 px-6 py-5">
            <div>
                <h2 class="text-xl font-bold text-slate-800">
                    {{ $policeStation->name }}
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Station Code: {{ $policeStation->code }}
                </p>
            </div>

            @if ($policeStation->status === 'active')
                <span class="rounded-full bg-green-100 px-4 py-2 text-sm font-semibold text-green-700">
                    Active
                </span>
            @else
                <span class="rounded-full bg-red-100 px-4 py-2 text-sm font-semibold text-red-700">
                    Inactive
                </span>
            @endif
        </div>

        <div class="grid grid-cols-1 gap-6 p-6 md:grid-cols-2">

            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Region</p>
                <p class="mt-2 text-sm font-medium text-slate-800">
                    {{ $policeStation->division->region->name }}
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Division</p>
                <p class="mt-2 text-sm font-medium text-slate-800">
                    {{ $policeStation->division->name }}
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Station Address</p>
                <p class="mt-2 text-sm text-slate-800">
                    {{ $policeStation->address ?? 'Not provided' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Telephone</p>
                <p class="mt-2 text-sm text-slate-800">
                    {{ $policeStation->telephone ?? 'Not provided' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Official Email</p>
                <p class="mt-2 text-sm text-slate-800">
                    {{ $policeStation->email ?? 'Not provided' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Registration Date</p>
                <p class="mt-2 text-sm text-slate-800">
                    {{ $policeStation->created_at->format('d M Y, h:i A') }}
                </p>
            </div>

            <div class="md:col-span-2">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Additional Information</p>
                <p class="mt-2 whitespace-pre-line text-sm leading-6 text-slate-700">
                    {{ $policeStation->description ?? 'No additional information provided.' }}
                </p>
            </div>

        </div>

        <div class="border-t border-slate-200 bg-slate-50 px-6 py-5">
            <h3 class="mb-4 text-sm font-semibold text-slate-800">Record Attribution</h3>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">

                <div>
                    <p class="text-xs text-slate-500">Created By</p>
                    <p class="mt-1 text-sm font-medium text-slate-800">
                        {{ $policeStation->creator->name ?? 'Unknown' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-500">Last Updated By</p>
                    <p class="mt-1 text-sm font-medium text-slate-800">
                        {{ $policeStation->updater->name ?? 'Not updated' }}
                    </p>
                </div>

            </div>
        </div>

    </div>

</div>

@endsection
