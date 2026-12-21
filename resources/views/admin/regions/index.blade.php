@extends('layouts.app')

@section('title', 'Regions')
@section('breadcrumb', 'Regions')
@section('page-title', 'Regions Management')
@section('page-description', 'Manage the geographical and operational regions of the Gambia Police Force.')

@section('content')

<div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">     <div>         <h2 class="text-lg font-bold text-[#10243A]">Regional Registry</h2>         <p class="text-sm text-slate-500">Registered police regions</p>     </div>

@if(auth()->user()->hasPermission('regions.create'))
    <a href="{{ route('admin.regions.create') }}"
       class="inline-flex items-center justify-center rounded-lg bg-[#10243A] px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-700">
        + Register Region
    </a>
@endif

</div>

@if(session('success'))
<div class="mb-5 rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-700">
{{ session('success') }}
</div>
@endif

<div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

<div class="border-b border-slate-200 p-5">
    <h3 class="font-bold text-[#10243A]">All Regions</h3>
    <p class="mt-1 text-xs text-slate-500">
        Total records: {{ $regions->total() }}
    </p>
</div>

<div class="overflow-x-auto">
    <table class="w-full text-left text-sm">

        <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
            <tr>
                <th class="px-6 py-4">Region</th>
                <th class="px-6 py-4">Code</th>
                <th class="px-6 py-4">Status</th>
                <th class="px-6 py-4">Created By</th>
                <th class="px-6 py-4">Date Registered</th>
                <th class="min-w-[260px] px-6 py-4 text-right">Actions</th>
            </tr>
        </thead>

        <tbody class="divide-y divide-slate-100">

            @forelse($regions as $region)

                <tr class="transition hover:bg-slate-50">

                    <td class="px-6 py-4">
                        <p class="font-semibold text-slate-800">
                            {{ $region->name }}
                        </p>
                        <p class="mt-1 text-xs text-slate-500">
                            {{ Str::limit($region->description, 55) }}
                        </p>
                    </td>

                    <td class="px-6 py-4 font-mono text-slate-600">
                        {{ $region->code }}
                    </td>

                    <td class="px-6 py-4">
                        <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold
                            {{ $region->status === 'active'
                                ? 'bg-green-100 text-green-700'
                                : 'bg-red-100 text-red-700' }}">
                            {{ ucfirst($region->status) }}
                        </span>
                    </td>

                    <td class="px-6 py-4 text-slate-600">
                        {{ $region->creator?->name ?? 'System' }}
                    </td>

                    <td class="px-6 py-4 text-slate-600">
                        {{ $region->created_at?->format('d M Y') }}
                    </td>

                    <td class="px-6 py-4">
                        <div class="flex flex-wrap items-center justify-end gap-2">

                            @if(auth()->user()->hasPermission('regions.view'))
                                <a href="{{ route('admin.regions.show', $region) }}"
                                   class="inline-flex min-w-[68px] items-center justify-center rounded-lg border border-blue-200 bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-700 transition hover:border-blue-400 hover:bg-blue-100">
                                    View
                                </a>
                            @endif

                            @if(auth()->user()->hasPermission('regions.update'))
                                <a href="{{ route('admin.regions.edit', $region) }}"
                                   class="inline-flex min-w-[68px] items-center justify-center rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-xs font-semibold text-amber-700 transition hover:border-amber-400 hover:bg-amber-100">
                                    Edit
                                </a>

                                <form method="POST"
                                      action="{{ route('admin.regions.status', $region) }}"
                                      onsubmit="return confirm('Are you sure you want to {{ $region->status === 'active' ? 'deactivate' : 'activate' }} this region?')">
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit"
                                            class="inline-flex min-w-[100px] items-center justify-center rounded-lg border px-3 py-2 text-xs font-semibold transition
                                            {{ $region->status === 'active'
                                                ? 'border-red-200 bg-red-50 text-red-700 hover:border-red-400 hover:bg-red-100'
                                                : 'border-green-200 bg-green-50 text-green-700 hover:border-green-400 hover:bg-green-100' }}">
                                        {{ $region->status === 'active' ? 'Deactivate' : 'Activate' }}
                                    </button>
                                </form>
                            @endif

                        </div>
                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="6" class="px-6 py-16 text-center">
                        <div class="text-3xl text-slate-300">▤</div>

                        <h3 class="mt-3 font-semibold text-slate-700">
                            No Regions Registered
                        </h3>

                        <p class="mt-1 text-sm text-slate-500">
                            The regional registry is currently empty.
                        </p>

                        @if(auth()->user()->hasPermission('regions.create'))
                            <a href="{{ route('admin.regions.create') }}"
                               class="mt-4 inline-block font-semibold text-blue-600 hover:underline">
                                Register the first region
                            </a>
                        @endif
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>
</div>

<div class="border-t border-slate-200 p-5">
    {{ $regions->links() }}
</div>

</div>

@endsection
