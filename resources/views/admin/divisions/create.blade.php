@extends('layouts.app')

@section('title', 'Register Division')

@section('content')

<div class="mb-6">
    <a href="{{ route('admin.divisions.index') }}"
       class="text-sm font-medium text-blue-600 hover:underline">
        ← Back to Divisions
    </a>

    <h1 class="mt-3 text-2xl font-bold text-slate-800">
        Register New Division
    </h1>

    <p class="mt-1 text-sm text-slate-500">
        Enter the division details and assign it to a region.
    </p>
</div>

<div class="max-w-3xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">

    @if($errors->any())
        <div class="mb-5 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <p class="mb-2 font-semibold">Please correct the following errors:</p>

            <ul class="list-inside list-disc space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.divisions.store') }}" method="POST">
        @csrf

        <div class="mb-5">
            <label for="region_id" class="mb-2 block text-sm font-semibold text-slate-700">
                Region <span class="text-red-500">*</span>
            </label>

            <select name="region_id" id="region_id" required
                    class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">

                <option value="">Select Region</option>

                @foreach($regions as $region)
                    <option value="{{ $region->id }}"
                        {{ old('region_id') == $region->id ? 'selected' : '' }}>
                        {{ $region->name }} ({{ $region->code }})
                    </option>
                @endforeach

            </select>

            @error('region_id')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror

            @if($regions->isEmpty())
                <p class="mt-2 text-xs text-red-600">
                    No active regions are available. Register or activate a region first.
                </p>
            @endif
        </div>

        <div class="mb-5">
            <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">
                Division Name <span class="text-red-500">*</span>
            </label>

            <input type="text" name="name" id="name"
                   value="{{ old('name') }}"
                   required maxlength="100"
                   placeholder="Enter division name"
                   class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">

            @error('name')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-5">
            <label for="code" class="mb-2 block text-sm font-semibold text-slate-700">
                Division Code <span class="text-red-500">*</span>
            </label>

            <input type="text" name="code" id="code"
                   value="{{ old('code') }}"
                   required maxlength="30"
                   placeholder="Example: DEV-DIV-01"
                   class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">

            @error('code')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror

            <p class="mt-1 text-xs text-slate-500">
                Use letters, numbers, hyphens or underscores.
            </p>
        </div>

        <div class="mb-6">
            <label for="description" class="mb-2 block text-sm font-semibold text-slate-700">
                Description
            </label>

            <textarea name="description" id="description" rows="4"
                      maxlength="2000"
                      placeholder="Enter division description (optional)"
                      class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">{{ old('description') }}</textarea>

            @error('description')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center gap-3 border-t border-slate-100 pt-5">

            <button type="submit"
                    @disabled($regions->isEmpty())
                    class="rounded-lg bg-[#10243A] px-6 py-3 text-sm font-semibold text-white hover:bg-[#1b3857] disabled:cursor-not-allowed disabled:opacity-50">
                Register Division
            </button>

            <a href="{{ route('admin.divisions.index') }}"
               class="rounded-lg border border-slate-300 px-6 py-3 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                Cancel
            </a>

        </div>

    </form>

</div>

@endsection
