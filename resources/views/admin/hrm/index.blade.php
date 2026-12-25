@extends('layouts.app')

@section('title', 'Human Resource Management')
@section('page-title', 'Human Resource Management')
@section('page-description', 'Personnel records and rank hierarchy from the Inspector General of Police to junior officers.')

@section('content')
    @if (session('success'))
        <div class="mb-5 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ session('success') }}</div>
    @endif

    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-lg font-bold text-[#10243A]">Personnel registry</h2>
            <p class="mt-1 text-sm text-slate-500">{{ $personnel->total() }} personnel profiles</p>
        </div>
        @if (auth()->user()->hasPermission('hrm.create'))
            <a href="{{ route('admin.hrm.create') }}" class="rounded-lg bg-[#10243A] px-4 py-2.5 text-sm font-semibold text-white">+ Add Personnel Profile</a>
        @endif
    </div>

    <section class="theme-card overflow-hidden rounded-2xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-4">Personnel</th>
                        <th class="px-5 py-4">Service No.</th>
                        <th class="px-5 py-4">Rank</th>
                        <th class="px-5 py-4">Regiment</th>
                        <th class="px-5 py-4">Department</th>
                        <th class="px-5 py-4">Status</th>
                        @if (auth()->user()->hasPermission('hrm.update') || auth()->user()->hasPermission('hrm.delete'))
                            <th class="px-5 py-4">Actions</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($personnel as $profile)
                        <tr>
                            <td class="px-5 py-4"><a href="{{ route('admin.hrm.show', $profile) }}" class="font-semibold text-[#10243A] hover:underline">{{ $profile->name }} {{ $profile->surname }}</a></td>
                            <td class="px-5 py-4 font-mono">{{ $profile->service_number }}</td>
                            <td class="px-5 py-4">{{ $profile->rank }}</td>
                            <td class="px-5 py-4">{{ $profile->regiment ?: '—' }}</td>
                            <td class="px-5 py-4">{{ $profile->department?->name ?? 'Unassigned' }}</td>
                            <td class="px-5 py-4">{{ str($profile->employment_status)->headline() }}</td>
                            @if (auth()->user()->hasPermission('hrm.update') || auth()->user()->hasPermission('hrm.delete'))
                                <td class="px-5 py-4">
                                    <div class="flex gap-3">
                                        @if (auth()->user()->hasPermission('hrm.update'))
                                            <a href="{{ route('admin.hrm.edit', $profile) }}" class="font-semibold text-amber-600">Edit</a>
                                        @endif
                                        @if (auth()->user()->hasPermission('hrm.delete'))
                                            <form method="POST" action="{{ route('admin.hrm.destroy', $profile) }}" onsubmit="return confirm('Delete this personnel record?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="font-semibold text-red-600">Delete</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-5 py-12 text-center text-slate-500">No personnel profiles registered.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($personnel->hasPages())
            <div class="border-t border-slate-200 p-4">{{ $personnel->links() }}</div>
        @endif
    </section>

    <section class="theme-card mt-6 rounded-2xl p-6">
        <h3 class="font-bold text-[#10243A]">Police rank hierarchy</h3>
        <p class="mt-1 text-sm text-slate-500">Highest to lowest rank.</p>
        <div class="mt-4 flex flex-wrap gap-2">
            @foreach ($ranks as $rank)
                <span class="rounded-full bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-700">{{ $rank['name'] }}</span>
            @endforeach
        </div>
    </section>
@endsection
