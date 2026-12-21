@extends('layouts.app')

@section('title', 'Police Post Details')
@section('breadcrumb', 'Police Posts / Details')
@section('page-title', 'Police Post Details')
@section('page-description', 'View the registered police post and its organisational information.')

@section('content')
<div class="max-w-5xl space-y-6">

    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h2 class="text-xl font-semibold text-slate-800">
                {{ $policePost->name }}
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Reference Code: {{ $policePost->code }}
            </p>
        </div>

        <div class="flex gap-3">
            <a href="{{ route('admin.police-posts.index') }}"
               class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">
                Back
            </a>

            @if (auth()->user()->hasPermission('police_posts.update'))
                <a href="{{ route('admin.police-posts.edit', $policePost) }}"
                   class="rounded-lg bg-[#10243A] px-4 py-2 text-sm font-semibold text-white hover:bg-[#1b3858]">
                    Edit Police Post
                </a>
            @endif
        </div>
    </div>

    <div class="grid gap-6 md:grid-cols-2">

        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h3 class="mb-5 border-b border-slate-100 pb-3 text-base font-semibold text-slate-800">
                Police Post Information
            </h3>

            <dl class="space-y-5">

                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-slate-400">Post Name</dt>
                    <dd class="mt-1 font-medium text-slate-800">{{ $policePost->name }}</dd>
                </div>

                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-slate-400">Post Code</dt>
                    <dd class="mt-1 font-medium text-slate-800">{{ $policePost->code }}</dd>
                </div>

                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-slate-400">Address / Location</dt>
                    <dd class="mt-1 text-slate-700">{{ $policePost->address ?: 'Not provided' }}</dd>
                </div>

                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-slate-400">Status</dt>
                    <dd class="mt-2">
                        @if ($policePost->status === 'active')
                            <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                Active
                            </span>
                        @else
                            <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                                Inactive
                            </span>
                        @endif
                    </dd>
                </div>

                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-slate-400">Description</dt>
                    <dd class="mt-1 whitespace-pre-line text-sm text-slate-700">
                        {{ $policePost->description ?: 'No description provided.' }}
                    </dd>
                </div>

            </dl>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h3 class="mb-5 border-b border-slate-100 pb-3 text-base font-semibold text-slate-800">
                Organisational Location
            </h3>

            <dl class="space-y-5">

                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-slate-400">Region</dt>
                    <dd class="mt-1 font-medium text-slate-800">
                        {{ $policePost->policeStation->division->region->name ?? 'Not available' }}
                    </dd>
                </div>

                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-slate-400">Division</dt>
                    <dd class="mt-1 font-medium text-slate-800">
                        {{ $policePost->policeStation->division->name ?? 'Not available' }}
                    </dd>
                </div>

                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-slate-400">Parent Police Station</dt>
                    <dd class="mt-1 font-medium text-slate-800">
                        {{ $policePost->policeStation->name ?? 'Not available' }}
                    </dd>
                </div>

                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-slate-400">Station Code</dt>
                    <dd class="mt-1 text-slate-700">
                        {{ $policePost->policeStation->code ?? 'Not available' }}
                    </dd>
                </div>

            </dl>
        </div>

    </div>

    <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <h3 class="mb-5 border-b border-slate-100 pb-3 text-base font-semibold text-slate-800">
            Record Information
        </h3>

        <div class="grid gap-6 md:grid-cols-3">

            <div>
                <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Registered By</p>
                <p class="mt-1 font-medium text-slate-800">
                    {{ $policePost->creator->name ?? 'System' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Last Updated By</p>
                <p class="mt-1 font-medium text-slate-800">
                    {{ $policePost->updater->name ?? 'Not updated' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Registration Date</p>
                <p class="mt-1 font-medium text-slate-800">
                    {{ $policePost->created_at?->format('d M Y, h:i A') }}
                </p>
            </div>

        </div>
    </div>

</div>
@endsection
