@extends('layouts.app')

@section('title', 'Division Details')

@section('content')

<div class="mb-6">
    <a href="{{ route('admin.divisions.index') }}"
       class="text-sm font-medium text-blue-600 hover:underline">
        ← Back to Divisions
    </a>

    <div class="mt-3 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">
                Division Details
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                View registered division information.
            </p>
        </div>

        @if(auth()->user()->hasPermission('divisions.update'))
            <a href="{{ route('admin.divisions.edit', $division) }}"
               class="rounded-lg bg-[#10243A] px-5 py-3 text-sm font-semibold text-white hover:bg-[#1b3857]">
                Edit Division
            </a>
        @endif
    </div>
</div>

<div class="max-w-4xl overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

    <div class="border-b border-slate-200 bg-slate-50 px-6 py-5">
        <h2 class="text-lg font-bold text-slate-800">
            {{ $division->name }}
        </h2>

        <p class="mt-1 text-sm text-slate-500">
            Division Code: {{ $division->code }}
        </p>
    </div>

    <div class="grid gap-6 p-6 md:grid-cols-2">

        <div>
            <p class="text-xs font-semibold uppercase text-slate-400">
                Division Name
            </p>
            <p class="mt-2 font-medium text-slate-800">
                {{ $division->name }}
            </p>
        </div>

        <div>
            <p class="text-xs font-semibold uppercase text-slate-400">
                Division Code
            </p>
            <p class="mt-2 font-medium text-slate-800">
                {{ $division->code }}
            </p>
        </div>

        <div>
            <p class="text-xs font-semibold uppercase text-slate-400">
                Assigned Region
            </p>
            <p class="mt-2 font-medium text-slate-800">
                {{ $division->region->name ?? '—' }}
            </p>
        </div>

        <div>
            <p class="text-xs font-semibold uppercase text-slate-400">
                Status
            </p>

            <p class="mt-2">
                @if($division->status === 'active')
                    <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                        Active
                    </span>
                @else
                    <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                        Inactive
                    </span>
                @endif
            </p>
        </div>

        <div class="md:col-span-2">
            <p class="text-xs font-semibold uppercase text-slate-400">
                Description
            </p>
            <p class="mt-2 whitespace-pre-line text-sm text-slate-700">
                {{ $division->description ?: 'No description provided.' }}
            </p>
        </div>

    </div>

    <div class="border-t border-slate-200 bg-slate-50 px-6 py-5">

        <h3 class="mb-4 font-semibold text-slate-800">
            Record Information
        </h3>

        <div class="grid gap-5 md:grid-cols-2">

            <div>
                <p class="text-xs text-slate-400">Created By</p>
                <p class="mt-1 text-sm font-medium text-slate-700">
                    {{ $division->creator->name ?? '—' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-400">Last Updated By</p>
                <p class="mt-1 text-sm font-medium text-slate-700">
                    {{ $division->updater->name ?? '—' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-400">Date Created</p>
                <p class="mt-1 text-sm font-medium text-slate-700">
                    {{ $division->created_at->format('d M Y, h:i A') }}
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-400">Last Updated</p>
                <p class="mt-1 text-sm font-medium text-slate-700">
                    {{ $division->updated_at->format('d M Y, h:i A') }}
                </p>
            </div>

        </div>

    </div>

</div>


@endsection
