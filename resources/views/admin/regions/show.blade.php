@extends('layouts.app')

@section('title', 'Region Details')
@section('breadcrumb', 'Regions / Details')
@section('page-title', 'Region Details')
@section('page-description', 'View regional registry information.')

@section('content')

<div class="max-w-3xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">

    <div class="mb-6 flex items-center justify-between border-b border-slate-100 pb-5">
        <div>
            <h2 class="text-xl font-bold text-[#10243A]">
                {{ $region->name }}
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Regional registry record
            </p>
        </div>

        <span class="rounded-full px-3 py-1 text-xs font-semibold
            {{ $region->status === 'active'
                ? 'bg-green-100 text-green-700'
                : 'bg-red-100 text-red-700' }}">
            {{ ucfirst($region->status) }}
        </span>
    </div>

    <div class="grid gap-6 sm:grid-cols-2">

        <div>
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                Region Name
            </p>
            <p class="mt-2 font-semibold text-slate-800">
                {{ $region->name }}
            </p>
        </div>

        <div>
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                Region Code
            </p>
            <p class="mt-2 font-mono font-semibold text-slate-800">
                {{ $region->code }}
            </p>
        </div>

        <div class="sm:col-span-2">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                Description
            </p>
            <p class="mt-2 text-sm text-slate-700">
                {{ $region->description ?: 'No description provided.' }}
            </p>
        </div>

        <div>
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                Created By
            </p>
            <p class="mt-2 text-sm text-slate-700">
                {{ $region->creator?->name ?? 'System' }}
            </p>
        </div>

        <div>
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                Last Updated By
            </p>
            <p class="mt-2 text-sm text-slate-700">
                {{ $region->updater?->name ?? 'Not updated' }}
            </p>
        </div>

        <div>
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                Date Registered
            </p>
            <p class="mt-2 text-sm text-slate-700">
                {{ $region->created_at?->format('d M Y, h:i A') }}
            </p>
        </div>

        <div>
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                Last Updated
            </p>
            <p class="mt-2 text-sm text-slate-700">
                {{ $region->updated_at?->format('d M Y, h:i A') }}
            </p>
        </div>

    </div>

    <div class="mt-8 flex justify-end gap-3 border-t border-slate-100 pt-5">

        <a href="{{ route('admin.regions.index') }}"
           class="rounded-lg border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-600 hover:bg-slate-50">
            Back to Regions
        </a>

        @if(auth()->user()->hasPermission('regions.update'))
            <a href="{{ route('admin.regions.edit', $region) }}"
               class="rounded-lg bg-[#10243A] px-6 py-3 text-sm font-semibold text-white hover:bg-slate-700">
                Edit Region
            </a>
        @endif

    </div>

</div>

@endsection
