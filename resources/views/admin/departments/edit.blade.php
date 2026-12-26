@extends('layouts.app')

@section('title', 'Edit Department')
@section('breadcrumb', 'Departments / Edit')
@section('page-title', 'Edit Department')
@section('page-description', 'Update departmental registry information.')

@section('content')

<div class="max-w-3xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">

    <form method="POST" action="{{ route('admin.departments.update', $department) }}">
        @csrf
        @method('PUT')

        <div class="space-y-6">

            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">
                    Department Name *
                </label>

                <input type="text"
                       name="name"
                       value="{{ old('name', $department->name) }}"
                       required
                       maxlength="255"
                       class="w-full rounded-lg border border-slate-300 px-4 py-3">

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
                       value="{{ old('code', $department->code) }}"
                       required
                       maxlength="30"
                       class="w-full rounded-lg border border-slate-300 px-4 py-3">

                @error('code')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">
                    Parent Department
                </label>

                <select name="parent_id"
                        class="w-full rounded-lg border border-slate-300 px-4 py-3">
                    <option value="">No parent (top-level department)</option>
                    @foreach($departments as $parent)
                        <option value="{{ $parent->id }}" @selected((string) old('parent_id', $department->parent_id) === (string) $parent->id)>
                            {{ $parent->name }}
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
                          class="w-full rounded-lg border border-slate-300 px-4 py-3">{{ old('description', $department->description) }}</textarea>

                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="rounded-lg bg-slate-50 p-4">
                <p class="text-sm font-semibold text-slate-700">Current Status</p>

                <p class="mt-1 text-sm {{ $department->status === 'active' ? 'text-green-600' : 'text-red-600' }}">
                    {{ ucfirst($department->status) }}
                </p>

                <p class="mt-1 text-xs text-slate-500">
                    Use the department registry to activate or deactivate this department.
                </p>
            </div>

            <div class="flex justify-end gap-3 border-t border-slate-100 pt-5">

                <a href="{{ route('admin.departments.index') }}"
                   class="rounded-lg border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-600">
                    Cancel
                </a>

                <button type="submit"
                        class="rounded-lg bg-[#10243A] px-6 py-3 text-sm font-semibold text-white">
                    Update Department
                </button>

            </div>

        </div>

    </form>

</div>

@endsection
