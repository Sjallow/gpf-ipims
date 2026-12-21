@extends('layouts.app')

@section('title', 'Register Police Post')
@section('breadcrumb', 'Police Posts / Register')
@section('page-title', 'Register Police Post')
@section('page-description', 'Register a new police post under an existing police station.')

@section('content')
<div class="max-w-4xl space-y-6">

    @if ($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <ul class="list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm md:p-8">

        <div class="mb-6 border-b border-slate-100 pb-5">
            <h2 class="text-lg font-semibold text-slate-800">
                Police Post Information
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Complete the information below to register a police post.
            </p>
        </div>

        <form action="{{ route('admin.police-posts.store') }}" method="POST" class="space-y-6">
            @csrf

            <div>
                <label for="police_station_id" class="mb-2 block text-sm font-medium text-slate-700">
                    Parent Police Station <span class="text-red-500">*</span>
                </label>

                <select name="police_station_id"
                        id="police_station_id"
                        required
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-[#C49A45] focus:outline-none focus:ring-2 focus:ring-[#C49A45]/20">

                    <option value="">Select Police Station</option>

                    @foreach ($stations as $station)
                        <option value="{{ $station->id }}"
                            {{ old('police_station_id') == $station->id ? 'selected' : '' }}>
                            {{ $station->name }} —
                            {{ $station->division->name ?? 'No Division' }} —
                            {{ $station->division->region->name ?? 'No Region' }}
                        </option>
                    @endforeach

                </select>

                @if ($stations->isEmpty())
                    <p class="mt-2 text-sm text-amber-600">
                        No active Police Stations are available. Register an active station first.
                    </p>
                @endif
            </div>

            <div class="grid gap-6 md:grid-cols-2">

                <div>
                    <label for="name" class="mb-2 block text-sm font-medium text-slate-700">
                        Police Post Name <span class="text-red-500">*</span>
                    </label>

                    <input type="text"
                           name="name"
                           id="name"
                           value="{{ old('name') }}"
                           required
                           maxlength="150"
                           placeholder="Enter police post name"
                           class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-[#C49A45] focus:outline-none focus:ring-2 focus:ring-[#C49A45]/20">
                </div>

                <div>
                    <label for="code" class="mb-2 block text-sm font-medium text-slate-700">
                        Police Post Code <span class="text-red-500">*</span>
                    </label>

                    <input type="text"
                           name="code"
                           id="code"
                           value="{{ old('code') }}"
                           required
                           maxlength="30"
                           placeholder="Example: POST-001"
                           class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-[#C49A45] focus:outline-none focus:ring-2 focus:ring-[#C49A45]/20">

                    <p class="mt-1 text-xs text-slate-400">
                        Letters, numbers, hyphens and underscores only.
                    </p>
                </div>

            </div>

            <div>
                <label for="address" class="mb-2 block text-sm font-medium text-slate-700">
                    Address / Location
                </label>

                <input type="text"
                       name="address"
                       id="address"
                       value="{{ old('address') }}"
                       maxlength="255"
                       placeholder="Enter post location"
                       class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-[#C49A45] focus:outline-none focus:ring-2 focus:ring-[#C49A45]/20">
            </div>

            <div>
                <label for="description" class="mb-2 block text-sm font-medium text-slate-700">
                    Description
                </label>

                <textarea name="description"
                          id="description"
                          rows="4"
                          maxlength="2000"
                          placeholder="Additional information about the police post..."
                          class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-[#C49A45] focus:outline-none focus:ring-2 focus:ring-[#C49A45]/20">{{ old('description') }}</textarea>
            </div>

            <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:justify-end">

                <a href="{{ route('admin.police-posts.index') }}"
                   class="rounded-lg border border-slate-300 px-5 py-3 text-center text-sm font-medium text-slate-600 hover:bg-slate-50">
                    Cancel
                </a>

                <button type="submit"
                        {{ $stations->isEmpty() ? 'disabled' : '' }}
                        class="rounded-lg bg-[#10243A] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#1b3858] disabled:cursor-not-allowed disabled:opacity-50">
                    Register Police Post
                </button>

            </div>

        </form>
    </div>
</div>
@endsection
