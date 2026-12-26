@extends('layouts.app')

@section('title', 'Departments')
@section('breadcrumb', 'Departments')
@section('page-title', 'Departments Management')
@section('page-description', 'Manage and maintain the Gambia Police Force departmental registry.')

@section('content')

<div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

    <div>
        <h2 class="text-lg font-bold text-[#10243A]">Department Registry</h2>
        <p class="text-sm text-slate-500">Registered institutional departments</p>
    </div>

    @if(auth()->user()->hasPermission('departments.create'))
        <a href="{{ route('admin.departments.create') }}"
           class="rounded-lg bg-[#10243A] px-5 py-3 text-center text-sm font-semibold text-white hover:bg-slate-700">
            + Register Department
        </a>
    @endif

</div>

@if(session('success'))
    <div class="mb-5 rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-700">
        {{ session('success') }}
    </div>
@endif

<div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

    <div class="border-b border-slate-200 p-5">
        <h3 class="font-bold text-[#10243A]">All Departments</h3>
        <p class="mt-1 text-xs text-slate-500">
            Total records: {{ $departments->total() }}
        </p>
    </div>

    <div class="overflow-x-auto">

        <table class="w-full text-left text-sm">

            <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-6 py-4">Department</th>
                    <th class="px-6 py-4">Code</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4">Created By</th>
                    <th class="px-6 py-4">Date Registered</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100">

                @forelse($departments as $department)

                    <tr class="hover:bg-slate-50">

                        <td class="px-6 py-4">
                            <p class="font-semibold text-slate-800">
                                {{ $department->name }}
                            </p>
                            <p class="mt-1 text-xs text-slate-500">
                                {{ Str::limit($department->description, 55) }}
                            </p>
                            @foreach($department->children as $child)
                                <p class="mt-2 border-l-2 border-slate-300 pl-3 text-sm font-medium text-slate-700">
                                    <span class="mr-1 text-slate-400">↳</span>{{ $child->name }}
                                </p>
                            @endforeach
                        </td>

                        <td class="px-6 py-4 font-mono text-slate-600">
                            {{ $department->code }}
                        </td>

                        <td class="px-6 py-4">
                            <span class="rounded-full px-3 py-1 text-xs font-semibold
                                {{ $department->status === 'active'
                                    ? 'bg-green-100 text-green-700'
                                    : 'bg-red-100 text-red-700' }}">
                                {{ ucfirst($department->status) }}
                            </span>
                        </td>

                        <td class="px-6 py-4 text-slate-600">
                            {{ $department->creator?->name ?? 'System' }}
                        </td>

                        <td class="px-6 py-4 text-slate-600">
                            {{ $department->created_at?->format('d M Y') }}
                        </td>

                        <td class="px-6 py-4 text-right">

                            <div class="flex justify-end gap-3">

                                @if(auth()->user()->hasPermission('departments.view'))
                                    <a href="{{ route('admin.departments.show', $department) }}"
                                       class="font-medium text-blue-600 hover:underline">
                                        View
                                    </a>
                                @endif

                                @if(auth()->user()->hasPermission('departments.update'))
                                    <a href="{{ route('admin.departments.edit', $department) }}"
                                       class="font-medium text-amber-600 hover:underline">
                                        Edit
                                    </a>
                                @endif
@if(auth()->user()->hasPermission('departments.update'))
    <form method="POST"
          action="{{ route('admin.departments.status', $department) }}"
          onsubmit="return confirm('Are you sure you want to {{ $department->status === 'active' ? 'deactivate' : 'activate' }} this department?')">

        @csrf
        @method('PATCH')

        <button type="submit"
                class="font-medium {{ $department->status === 'active' ? 'text-red-600' : 'text-green-600' }} hover:underline">

            {{ $department->status === 'active' ? 'Deactivate' : 'Activate' }}

        </button>
    </form>
@endif

@if(auth()->user()->hasRole('superadmin'))
    <form method="POST"
          action="{{ route('admin.departments.destroy', $department) }}"
          onsubmit="return confirm('Are you sure you want to delete this department?')">
        @csrf
        @method('DELETE')

        <button type="submit"
                class="font-medium text-red-600 hover:underline">
            Delete
        </button>
    </form>
@endif

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="6" class="px-6 py-16 text-center">

                            <div class="text-3xl text-slate-300">▤</div>

                            <h3 class="mt-3 font-semibold text-slate-700">
                                No Departments Registered
                            </h3>

                            <p class="mt-1 text-sm text-slate-500">
                                The departmental registry is currently empty.
                            </p>

                            @if(auth()->user()->hasPermission('departments.create'))
                                <a href="{{ route('admin.departments.create') }}"
                                   class="mt-4 inline-block font-semibold text-blue-600 hover:underline">
                                    Register the first department
                                </a>
                            @endif

                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="border-t border-slate-200 p-5">
        {{ $departments->links() }}
    </div>

</div>

@endsection
