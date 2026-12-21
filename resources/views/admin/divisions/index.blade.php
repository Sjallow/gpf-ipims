@extends('layouts.app')

@section('title', 'Divisions Management')
@section('breadcrumb', 'Administration / Divisions')
@section('page-title', 'Divisions Management')
@section('page-description', 'Manage police divisions and their regional assignments.')

@section('content')

<div class="space-y-6">

@if(session('success'))
    <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
        {{ session('success') }}
    </div>
@endif

{{-- Page heading --}}
<div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
    <div>
        <h2 class="text-lg font-bold text-[#10243A]">
            Registered Divisions
        </h2>
        <p class="mt-1 text-sm text-slate-500">
            Total divisions: {{ $divisions->total() }}
        </p>
    </div>

    @if(auth()->user()->hasPermission('divisions.create'))
        <a href="{{ route('admin.divisions.create') }}"
           class="inline-flex items-center justify-center rounded-lg bg-[#10243A] px-5 py-3 text-sm font-semibold text-white shadow-md transition duration-200 hover:-translate-y-0.5 hover:bg-[#1b3857] hover:shadow-lg">
            + Register Division
        </a>
    @endif
</div>

{{-- Divisions table --}}
<div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

    <div class="overflow-x-auto">
        <table class="w-full min-w-[1050px] text-left text-sm">

            <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-6 py-4">Division</th>
                    <th class="px-6 py-4">Code</th>
                    <th class="px-6 py-4">Region</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4">Created By</th>
                    <th class="px-6 py-4">Date Created</th>
                    <th class="min-w-[230px] px-6 py-4 text-center">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100">

                @forelse($divisions as $division)

                    <tr class="transition duration-150 hover:bg-slate-50">

                        <td class="px-6 py-5 font-semibold text-slate-800">
                            {{ $division->name }}
                        </td>

                        <td class="px-6 py-5 font-mono text-xs text-slate-600">
                            {{ $division->code }}
                        </td>

                        <td class="px-6 py-5 text-slate-600">
                            {{ $division->region->name ?? '—' }}
                        </td>

                        <td class="px-6 py-5">
                            @if($division->status === 'active')
                                <span class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                    Active
                                </span>
                            @else
                                <span class="inline-flex rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                                    Inactive
                                </span>
                            @endif
                        </td>

                        <td class="px-6 py-5 text-slate-600">
                            {{ $division->creator?->name ?? '—' }}
                        </td>

                        <td class="px-6 py-5 text-slate-600">
                            {{ $division->created_at?->format('d M Y') }}
                        </td>

                        {{-- Action buttons --}}
                        <td class="px-6 py-5">

                            <div class="grid grid-cols-2 gap-2 min-w-[190px]">

                                @if(auth()->user()->hasPermission('divisions.view'))
                                    <a href="{{ route('admin.divisions.show', $division) }}"
                                       class="inline-flex w-full items-center justify-center rounded-lg border border-blue-700 bg-blue-600 px-3 py-2.5 text-xs font-bold text-white shadow-sm transition duration-200 hover:-translate-y-0.5 hover:bg-blue-700 hover:shadow-md">
                                        View
                                    </a>
                                @endif

                                @if(auth()->user()->hasPermission('divisions.update'))
                                    <a href="{{ route('admin.divisions.edit', $division) }}"
                                       class="inline-flex w-full items-center justify-center rounded-lg border border-amber-500 bg-amber-400 px-3 py-2.5 text-xs font-bold text-amber-950 shadow-sm transition duration-200 hover:-translate-y-0.5 hover:bg-amber-500 hover:shadow-md">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.divisions.status', $division) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to {{ $division->status === 'active' ? 'deactivate' : 'activate' }} this division?')">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="inline-flex w-full items-center justify-center rounded-lg border px-3 py-2.5 text-xs font-bold text-white shadow-sm transition duration-200 hover:-translate-y-0.5 hover:shadow-md
                                                {{ $division->status === 'active'
                                                    ? 'border-red-700 bg-red-600 hover:bg-red-700'
                                                    : 'border-green-700 bg-green-600 hover:bg-green-700' }}">
                                            {{ $division->status === 'active' ? 'Deactivate' : 'Activate' }}
                                        </button>
                                    </form>
                                @endif

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="px-6 py-16 text-center">

                            <div class="text-4xl text-slate-300">▤</div>

                            <h3 class="mt-3 font-semibold text-slate-700">
                                No Divisions Registered
                            </h3>

                            <p class="mt-1 text-sm text-slate-500">
                                Registered divisions will appear here.
                            </p>

                            @if(auth()->user()->hasPermission('divisions.create'))
                                <a href="{{ route('admin.divisions.create') }}"
                                   class="mt-4 inline-flex items-center rounded-lg bg-[#10243A] px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#1b3857]">
                                    Register First Division
                                </a>
                            @endif

                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>
    </div>

    <div class="border-t border-slate-200 px-6 py-4">
        {{ $divisions->links() }}
    </div>

</div>

</div>

@endsection
