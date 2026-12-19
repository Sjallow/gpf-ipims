@extends('layouts.app')

@section('title', 'Divisions Management')

@section('content')

<div class="mb-6 flex justify-end">
    @if(auth()->user()->hasPermission('divisions.create'))
        <a href="{{ route('admin.divisions.create') }}"
           class="rounded-lg bg-[#10243A] px-5 py-3 text-sm font-semibold text-white hover:bg-[#1b3857]">
            + Register Division
        </a>
    @endif
</div>

@if(session('success'))
    <div class="mb-5 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
        {{ session('success') }}
    </div>
@endif

<div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

    <div class="border-b border-slate-200 px-6 py-4">
        <h2 class="font-semibold text-slate-800">Registered Divisions</h2>
        <p class="mt-1 text-xs text-slate-500">
            Total divisions: {{ $divisions->total() }}
        </p>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">

            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-6 py-4">Division</th>
                    <th class="px-6 py-4">Code</th>
                    <th class="px-6 py-4">Region</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4">Created By</th>
                    <th class="px-6 py-4">Date Created</th>
                    <th class="px-6 py-4">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100">

                @forelse($divisions as $division)

                    <tr class="hover:bg-slate-50">

                        <td class="px-6 py-4 font-semibold text-slate-800">
                            {{ $division->name }}
                        </td>

                        <td class="px-6 py-4 text-slate-600">
                            {{ $division->code }}
                        </td>

                        <td class="px-6 py-4 text-slate-600">
                            {{ $division->region->name ?? '—' }}
                        </td>

                        <td class="px-6 py-4">
                            @if($division->status === 'active')
                                <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                    Active
                                </span>
                            @else
                                <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                                    Inactive
                                </span>
                            @endif
                        </td>

                        <td class="px-6 py-4 text-slate-600">
                            {{ $division->creator->name ?? '—' }}
                        </td>

                        <td class="px-6 py-4 text-slate-600">
                            {{ $division->created_at->format('d M Y') }}
                        </td>

                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">

                                @if(auth()->user()->hasPermission('divisions.view'))
                                    <a href="{{ route('admin.divisions.show', $division) }}"
                                       class="font-medium text-blue-600 hover:underline">
                                        View
                                    </a>
                                @endif

                                @if(auth()->user()->hasPermission('divisions.update'))
                                    <a href="{{ route('admin.divisions.edit', $division) }}"
                                       class="font-medium text-amber-600 hover:underline">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.divisions.status', $division) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to change this division status?')">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="font-medium {{ $division->status === 'active' ? 'text-red-600' : 'text-green-600' }} hover:underline">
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
                                No divisions registered yet
                            </h3>

                            <p class="mt-1 text-sm text-slate-500">
                                Registered divisions will appear here.
                            </p>

                            @if(auth()->user()->hasPermission('divisions.create'))
                                <a href="{{ route('admin.divisions.create') }}"
                                   class="mt-4 inline-block rounded-lg bg-[#10243A] px-5 py-2 text-sm font-semibold text-white">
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


@endsection
@section('breadcrumb', 'Administration / Divisions')
@section('page-title', 'Divisions Management')
@section('page-description', 'Manage police divisions and their regional assignments.')
