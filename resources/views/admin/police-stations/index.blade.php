@extends('layouts.app')

@section('title', 'Police Stations Management')
@section('breadcrumb', 'Police Stations')
@section('page-title', 'Police Stations Management')
@section('page-description', 'Manage police stations across administrative divisions.')

@section('content')

<div class="space-y-6">

{{-- Header --}}
<div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
    <div>
        <h2 class="text-lg font-bold text-[#10243A]">
            Registered Police Stations
        </h2>
        <p class="mt-1 text-sm text-slate-500">
            Total registered stations:
            <span class="font-semibold text-slate-800">{{ $stations->total() }}</span>
        </p>
    </div>

    @if (auth()->user()->hasPermission('stations.create'))
        <a href="{{ route('admin.police-stations.create') }}"
           class="inline-flex items-center justify-center rounded-lg bg-[#10243A] px-5 py-3 text-sm font-semibold text-white shadow-md transition duration-200 hover:-translate-y-0.5 hover:bg-[#1b3857] hover:shadow-lg">
            + Register Police Station
        </a>
    @endif
</div>

{{-- Messages --}}
@if (session('success'))
    <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
        {{ session('error') }}
    </div>
@endif

{{-- Table --}}
<div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

    <div class="overflow-x-auto">

        <table class="w-full min-w-[1000px] text-left text-sm">

            <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-5 py-4">#</th>
                    <th class="px-5 py-4">Station</th>
                    <th class="px-5 py-4">Code</th>
                    <th class="px-5 py-4">Region</th>
                    <th class="px-5 py-4">Division</th>
                    <th class="px-5 py-4">Telephone</th>
                    <th class="px-5 py-4">Status</th>
                    <th class="w-[220px] min-w-[220px] px-4 py-4 text-center">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100">

                @forelse ($stations as $station)

                    <tr class="transition duration-150 hover:bg-slate-50">

                        <td class="px-5 py-5 text-slate-500">
                            {{ $stations->firstItem() + $loop->index }}
                        </td>

                        <td class="px-5 py-5 font-semibold text-slate-800">
                            {{ $station->name }}
                        </td>

                        <td class="px-5 py-5 font-mono text-xs text-slate-600">
                            {{ $station->code }}
                        </td>

                        <td class="px-5 py-5 text-slate-600">
                            {{ $station->division->region->name ?? '—' }}
                        </td>

                        <td class="px-5 py-5 text-slate-600">
                            {{ $station->division->name ?? '—' }}
                        </td>

                        <td class="px-5 py-5 text-slate-600">
                            {{ $station->telephone ?? '—' }}
                        </td>

                        <td class="px-5 py-5">
                            @if ($station->status === 'active')
                                <span class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                    Active
                                </span>
                            @else
                                <span class="inline-flex rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                                    Inactive
                                </span>
                            @endif
                        </td>

                        {{-- Actions --}}
                        <td class="px-5 py-5">

                            <div class="grid w-full grid-cols-2 gap-2">

                                @if (auth()->user()->hasPermission('stations.view'))
                                    <a href="{{ route('admin.police-stations.show', $station) }}"
                                       class="inline-flex w-full items-center justify-center rounded-lg border border-blue-700 bg-blue-600 px-3 py-2.5 text-xs font-bold text-white shadow-sm transition duration-200 hover:-translate-y-0.5 hover:bg-blue-700 hover:shadow-md">
                                        View
                                    </a>
                                @endif

                                @if (auth()->user()->hasPermission('stations.update'))
                                    <a href="{{ route('admin.police-stations.edit', $station) }}"
                                       class="inline-flex w-full items-center justify-center rounded-lg border border-amber-500 bg-amber-400 px-3 py-2.5 text-xs font-bold text-amber-950 shadow-sm transition duration-200 hover:-translate-y-0.5 hover:bg-amber-500 hover:shadow-md">
                                        Edit
                                    </a>

                                    <form method="POST"
                                          action="{{ route('admin.police-stations.status', $station) }}"
                                          onsubmit="return confirm('Are you sure you want to {{ $station->status === 'active' ? 'deactivate' : 'activate' }} this station?')">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="inline-flex w-full items-center justify-center rounded-lg border px-3 py-2.5 text-xs font-bold text-white shadow-sm transition duration-200 hover:-translate-y-0.5 hover:shadow-md
                                                {{ $station->status === 'active'
                                                    ? 'border-red-700 bg-red-600 hover:bg-red-700'
                                                    : 'border-green-700 bg-green-600 hover:bg-green-700' }}">
                                            {{ $station->status === 'active' ? 'Deactivate' : 'Activate' }}
                                        </button>
                                    </form>
                                @endif

                                @if (auth()->user()->hasPermission('stations.delete'))
                                    <form method="POST"
                                          action="{{ route('admin.police-stations.destroy', $station) }}"
                                          onsubmit="return confirm('WARNING: Permanently delete this police station? This action cannot be undone.')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="inline-flex w-full items-center justify-center rounded-lg border border-red-800 bg-red-700 px-3 py-2.5 text-xs font-bold text-white shadow-sm transition duration-200 hover:-translate-y-0.5 hover:bg-red-800 hover:shadow-md">
                                            Delete
                                        </button>
                                    </form>
                                @endif

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="8" class="px-5 py-16 text-center">

                            <div class="text-4xl text-slate-300">▤</div>

                            <h3 class="mt-3 font-semibold text-slate-700">
                                No Police Stations Registered
                            </h3>

                            <p class="mt-1 text-sm text-slate-500">
                                Registered police stations will appear here.
                            </p>

                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="border-t border-slate-200 px-5 py-4">
        {{ $stations->links() }}
    </div>

</div>

</div>

@endsection
