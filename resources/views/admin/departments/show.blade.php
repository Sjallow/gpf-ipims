@extends('layouts.app')

@section('title', 'Department Details')
@section('breadcrumb', 'Departments / Details')
@section('page-title', 'Department Details')
@section('page-description', 'View institutional department information.')

@section('content')

<div class="max-w-4xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">

    <div class="flex flex-wrap items-start justify-between gap-4 border-b border-slate-200 pb-5">

        <div>
            <h2 class="text-xl font-bold text-[#10243A]">
                {{ $department->name }}
            </h2>

            <p class="mt-1 font-mono text-sm text-slate-500">
                {{ $department->code }}
            </p>
        </div>

        <span class="rounded-full px-4 py-2 text-xs font-semibold
            {{ $department->status === 'active'
                ? 'bg-green-100 text-green-700'
                : 'bg-red-100 text-red-700' }}">
            {{ ucfirst($department->status) }}
        </span>

    </div>

    <div class="grid gap-6 py-6 sm:grid-cols-2">

        <div>
            <p class="text-xs uppercase text-slate-400">Department Name</p>
            <p class="mt-2 font-semibold">{{ $department->name }}</p>
        </div>

        <div>
            <p class="text-xs uppercase text-slate-400">Department Code</p>
            <p class="mt-2 font-semibold">{{ $department->code }}</p>
        </div>

        <div class="sm:col-span-2">
            <p class="text-xs uppercase text-slate-400">Description</p>
            <p class="mt-2 text-sm text-slate-700">
                {{ $department->description ?: 'No description provided.' }}
            </p>
        </div>

        <div>
            <p class="text-xs uppercase text-slate-400">Registered By</p>
            <p class="mt-2 font-semibold">
                {{ $department->creator?->name ?? 'System' }}
            </p>
        </div>

        <div>
            <p class="text-xs uppercase text-slate-400">Last Updated By</p>
            <p class="mt-2 font-semibold">
                {{ $department->updater?->name ?? 'Not updated' }}
            </p>
        </div>

        <div>
            <p class="text-xs uppercase text-slate-400">Date Registered</p>
            <p class="mt-2 font-semibold">
                {{ $department->created_at?->format('d M Y, h:i A') }}
            </p>
        </div>

        <div>
            <p class="text-xs uppercase text-slate-400">Last Updated</p>
            <p class="mt-2 font-semibold">
                {{ $department->updated_at?->format('d M Y, h:i A') }}
            </p>
        </div>

    </div>

    <div class="flex justify-end gap-3 border-t border-slate-100 pt-5">

        <a href="{{ route('admin.departments.index') }}"
           class="rounded-lg border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-600">
            Back
        </a>

        @if(auth()->user()->hasPermission('departments.update'))
            <a href="{{ route('admin.departments.edit', $department) }}"
               class="rounded-lg bg-[#10243A] px-5 py-3 text-sm font-semibold text-white">
                Edit Department
            </a>
        @endif

    </div>

</div>

@endsection
