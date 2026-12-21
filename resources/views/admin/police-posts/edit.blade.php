@extends('layouts.app')

@section('title', 'Edit Police Post')
@section('breadcrumb', 'Police Posts / Edit')
@section('page-title', 'Edit Police Post')
@section('page-description', 'Update police post information and organisational location.')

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
                Update Police Post Information
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Edit the information below and save your changes.
            </p>
        </div>

        <form action="{{ route('admin.police-posts.update', $policePost) }}"
              method="POST"
              class="space-y-6">

            @csrf
            @method('PUT')

            <div>
                <label for="police_station_id" class="mb-2 block text-sm font-medium text-slate-700">
                    Parent Police Station <span class="text-red-500">*</span>
                </label>

                <select name="police_station_id"
                        id="police_station_id"
                        required
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-[#C49A45] focus:outline-none focus:ring-2 focus:ring-[#C49A45]/20">

                    @foreach ($stations as $station)
                        <option value="{{ $station->id }}"
                            {{ old('police_station_id', $policePost->police_station_id) == $station->id ? 'selected' : '' }}>
                            {{ $station->name }} —
                            {{ $station->division->name ?? 'No Division' }} —
                            {{ $station->division->region->name ?? 'No Region' }}
                        </option>
                    @endforeach

                </select>
            </div>

            <div class="grid gap-6 md:grid-cols-2">

                <div>
                    <label for="name" class="mb-2 block text-sm font-medium text-slate-700">
                        Police Post Name <span class="text-red-500">*</span>
                    </label>

                    <input type="text"
                           name="name"
                           id="name"
                           value="{{ old('name', $policePost->name) }}"
                           required
                           maxlength="150"
                           class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-[#C49A45] focus:outline-none focus:ring-2 focus:ring-[#C49A45]/20">
                </div>

                <div>
                    <label for="code" class="mb-2 block text-sm font-medium text-slate-700">
                        Police Post Code <span class="text-red-500">*</span>
                    </label>

                    <input type="text"
                           name="code"
                           id="code"
                           value="{{ old('code', $policePost->code) }}"
                           required
                           maxlength="30"
                           class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-[#C49A45] focus:outline-none focus:ring-2 focus:ring-[#C49A45]/20">
                </div>

            </div>

            <div>
                <label for="address" class="mb-2 block text-sm font-medium text-slate-700">
                    Address / Location
                </label>

                <input type="text"
                       name="address"
                       id="address"
                       value="{{ old('address', $policePost->address) }}"
                       maxlength="255"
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
                          class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-[#C49A45] focus:outline-none focus:ring-2 focus:ring-[#C49A45]/20">{{ old('description', $policePost->description) }}</textarea>
            </div>

            <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:justify-end">

                <a href="{{ route('admin.police-posts.show', $policePost) }}"
                   class="rounded-lg border border-slate-300 px-5 py-3 text-center text-sm font-medium text-slate-600 hover:bg-slate-50">
                    Cancel
                </a>

                <button type="submit"
                        class="rounded-lg bg-[#10243A] px-6 py-3 text-sm font-semibold text-white hover:bg-[#1b3858]">
                    Save Changes
                </button>

            </div>

        </form>
    </div>
</div>
@endsection
