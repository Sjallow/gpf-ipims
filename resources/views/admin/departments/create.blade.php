@extends('layouts.app')

@section('title', 'Register Department')
@section('breadcrumb', 'Departments / Register')
@section('page-title', 'Register New Department')
@section('page-description', 'Add a department to the institutional registry.')

@section('content')

<div class="max-w-3xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">

    <form method="POST" action="{{ route('admin.departments.store') }}">
        @csrf

        <div class="space-y-6">

            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">
                    Department Name *
                </label>

                <input type="text"
                       name="name"
                       value="{{ old('name') }}"
                       required
                       maxlength="255"
                       placeholder="Enter official department name"
                       class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">
                    Department Code *
                </label>

                <input type="text"
                       name="code"
                       value="{{ old('code') }}"
                       required
                       maxlength="30"
                       placeholder="Example: CID"
                       class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                <p class="mt-1 text-xs text-slate-500">
                    Use a unique code containing letters, numbers, hyphens or underscores.
                </p>

                @error('code')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">
                    Parent Department
                </label>

                <select name="parent_id"
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                    <option value="">No parent (top-level department)</option>
                    @foreach($departments as $department)
                        <option value="{{ $department->id }}" @selected((string) old('parent_id') === (string) $department->id)>
                            {{ $department->name }}
                        </option>
                    @endforeach
                </select>

                @error('parent_id')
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
                          placeholder="Enter department description"
                          class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">{{ old('description') }}</textarea>

                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-wrap justify-end gap-3 border-t border-slate-100 pt-5">

                <a href="{{ route('admin.departments.index') }}"
                   class="rounded-lg border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                    Cancel
                </a>

                <button type="submit"
                        class="rounded-lg bg-[#10243A] px-6 py-3 text-sm font-semibold text-white hover:bg-slate-700">
                    Save Department
                </button>

            </div>

        </div>

    </form>

</div>

@endsection
