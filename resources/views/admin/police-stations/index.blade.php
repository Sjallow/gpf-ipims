@extends('layouts.app')

@section('breadcrumb', 'Police Stations')
@section('page-title', 'Police Stations Management')
@section('page-description', 'Manage police stations across administrative divisions.')

@section('content')

<div class="space-y-6">

    {{-- Header actions --}}
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <p class="text-sm text-slate-500">
                Total registered stations:
                <span class="font-semibold text-slate-800">{{ $stations->total() }}</span>
            </p>
        </div>

        @if (auth()->user()->hasPermission('stations.create'))
            <a href="{{ route('admin.police-stations.create') }}"
               class="rounded-lg bg-[#10243A] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#1b3857]">
                + Register Police Station
            </a>
        @endif
    </div>

    {{-- Success and error messages --}}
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

    {{-- Stations table --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

        <div class="overflow-x-auto">
            <table class="w-full min-w-[1050px] text-left text-sm">

                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-4">#</th>
                        <th class="px-5 py-4">Station</th>
                        <th class="px-5 py-4">Code</th>
                        <th class="px-5 py-4">Region</th>
                        <th class="px-5 py-4">Division</th>
                        <th class="px-5 py-4">Telephone</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4 text-right">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse ($stations as $station)
                        <tr class="transition hover:bg-slate-50">

                            <td class="px-5 py-4 text-slate-500">
                                {{ $stations->firstItem() + $loop->index }}
                            </td>

                            <td class="px-5 py-4 font-semibold text-slate-800">
                                {{ $station->name }}
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ $station->code }}
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ $station->division->region->name }}
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ $station->division->name }}
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ $station->telephone ?? '—' }}
                            </td>

                            <td class="px-5 py-4">
                                @if ($station->status === 'active')
                                    <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                        Active
                                    </span>
                                @else
                                    <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                                        Inactive
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex flex-wrap justify-end gap-2">

                                    @if (auth()->user()->hasPermission('stations.view'))
                                        <a href="{{ route('admin.police-stations.show', $station) }}"
                                           class="rounded-md bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-700 hover:bg-blue-100">
                                            View
                                        </a>
                                    @endif

                                    @if (auth()->user()->hasPermission('stations.update'))
                                        <a href="{{ route('admin.police-stations.edit', $station) }}"
                                           class="rounded-md bg-amber-50 px-3 py-2 text-xs font-semibold text-amber-700 hover:bg-amber-100">
                                            Edit
                                        </a>

                                        <form method="POST"
                                              action="{{ route('admin.police-stations.status', $station) }}"
                                              onsubmit="return confirm('Are you sure you want to change this station status?')">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                    class="rounded-md bg-slate-100 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-200">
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
                                                    class="rounded-md bg-red-50 px-3 py-2 text-xs font-semibold text-red-700 hover:bg-red-100">
                                                Delete
                                            </button>
                                        </form>
                                    @endif

                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-12 text-center text-slate-500">
                                No police stations have been registered yet.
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
