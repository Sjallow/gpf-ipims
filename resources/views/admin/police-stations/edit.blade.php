@extends('layouts.app')

@section('breadcrumb', 'Police Stations')
@section('page-title', 'Edit Police Station')
@section('page-description', 'Update police station information and administrative assignment.')

@section('content')

<div class="mx-auto max-w-5xl">

    <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">

        <div class="mb-6 border-b border-slate-200 pb-4">
            <h2 class="text-lg font-semibold text-slate-800">
                Update Station Information
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Editing: {{ $policeStation->name }}
            </p>
        </div>

        <form method="POST" action="{{ route('admin.police-stations.update', $policeStation) }}">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                {{-- Division --}}
                <div class="md:col-span-2">
                    <label for="division_id" class="mb-2 block text-sm font-medium text-slate-700">
                        Administrative Division <span class="text-red-500">*</span>
                    </label>

                    <select name="division_id" id="division_id" required
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                        @foreach ($divisions as $division)
                            <option value="{{ $division->id }}"
                                @selected(old('division_id', $policeStation->division_id) == $division->id)>
                                {{ $division->name }} — {{ $division->region->name }}
                            </option>
                        @endforeach

                    </select>

                    @error('division_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Station Name --}}
                <div>
                    <label for="name" class="mb-2 block text-sm font-medium text-slate-700">
                        Police Station Name <span class="text-red-500">*</span>
                    </label>

                    <input type="text" name="name" id="name"
                        value="{{ old('name', $policeStation->name) }}"
                        required maxlength="150"
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Station Code --}}
                <div>
                    <label for="code" class="mb-2 block text-sm font-medium text-slate-700">
                        Station Code <span class="text-red-500">*</span>
                    </label>

                    <input type="text" name="code" id="code"
                        value="{{ old('code', $policeStation->code) }}"
                        required maxlength="30"
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                    @error('code')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Address --}}
                <div class="md:col-span-2">
                    <label for="address" class="mb-2 block text-sm font-medium text-slate-700">
                        Station Address / Location
                    </label>

                    <input type="text" name="address" id="address"
                        value="{{ old('address', $policeStation->address) }}"
                        maxlength="255"
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                    @error('address')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Telephone --}}
                <div>
                    <label for="telephone" class="mb-2 block text-sm font-medium text-slate-700">
                        Telephone Number
                    </label>

                    <input type="text" name="telephone" id="telephone"
                        value="{{ old('telephone', $policeStation->telephone) }}"
                        maxlength="30"
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                    @error('telephone')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Email --}}
                <div>
                    <label for="email" class="mb-2 block text-sm font-medium text-slate-700">
                        Official Email Address
                    </label>

                    <input type="email" name="email" id="email"
                        value="{{ old('email', $policeStation->email) }}"
                        maxlength="255"
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                    @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Description --}}
                <div class="md:col-span-2">
                    <label for="description" class="mb-2 block text-sm font-medium text-slate-700">
                        Additional Information
                    </label>

                    <textarea name="description" id="description" rows="4"
                        maxlength="2000"
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100">{{ old('description', $policeStation->description) }}</textarea>

                    @error('description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <div class="mt-8 flex flex-wrap justify-end gap-3 border-t border-slate-200 pt-6">

                <a href="{{ route('admin.police-stations.index') }}"
                    class="rounded-lg border border-slate-300 px-5 py-3 text-sm font-medium text-slate-700 hover:bg-slate-100">
                    Cancel
                </a>

                <button type="submit"
                    class="rounded-lg bg-[#10243A] px-6 py-3 text-sm font-semibold text-white hover:bg-[#1b3857]">
                    Save Changes
                </button>

            </div>

        </form>

    </div>

</div>

@endsection
