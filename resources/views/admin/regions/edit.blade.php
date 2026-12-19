@extends('layouts.app')

@section('title', 'Edit Region')
@section('breadcrumb', 'Regions / Edit')
@section('page-title', 'Edit Region')
@section('page-description', 'Update regional registry information.')

@section('content')

<div class="max-w-3xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">

    <form method="POST" action="{{ route('admin.regions.update', $region) }}">
        @csrf
        @method('PUT')

        <div class="space-y-6">

            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">
                    Region Name *
                </label>

                <input type="text"
                       name="name"
                       value="{{ old('name', $region->name) }}"
                       required
                       maxlength="100"
                       class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">
                    Region Code *
                </label>

                <input type="text"
                       name="code"
                       value="{{ old('code', $region->code) }}"
                       required
                       maxlength="30"
                       class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                @error('code')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">
                    Description
                </label>

                <textarea name="description"
                          rows="5"
                          maxlength="2000"
                          class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">{{ old('description', $region->description) }}</textarea>

                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="rounded-lg bg-slate-50 p-4">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                    Current Status
                </p>

                <p class="mt-2 font-semibold {{ $region->status === 'active' ? 'text-green-700' : 'text-red-700' }}">
                    {{ ucfirst($region->status) }}
                </p>

                <p class="mt-1 text-xs text-slate-500">
                    To activate or deactivate this region, use the Regions Registry.
                </p>
            </div>

            <div class="flex flex-wrap justify-end gap-3 border-t border-slate-100 pt-5">

                <a href="{{ route('admin.regions.index') }}"
                   class="rounded-lg border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                    Cancel
                </a>

                <button type="submit"
                        class="rounded-lg bg-[#10243A] px-6 py-3 text-sm font-semibold text-white hover:bg-slate-700">
                    Update Region
                </button>

            </div>

        </div>

    </form>

</div>

@endsection
