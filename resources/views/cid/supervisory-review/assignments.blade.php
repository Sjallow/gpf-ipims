@extends('layouts.app')

@section('title', 'CID Supervisory Organizational Assignments')
@section('breadcrumb', 'Police Operations / CID / Supervisory Assignments')
@section('page-title', 'CID Supervisory Organizational Assignments')
@section('page-description', 'Configure station, region or all-case supervisory scopes. Operational approval permissions remain separate.')

@section('content')
<div class="space-y-6">
    @if(session('supervisory_action'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('supervisory_action') }}</div>
    @endif
    <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-bold text-[#10243A]">Create or Update Organizational Assignment</h2>
        <form method="POST" action="{{ route('cid.supervisory-review.assignment.store') }}" class="mt-5 grid gap-4 md:grid-cols-2">
            @csrf
            <select name="user_id" required class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                <option value="">Select user</option>
                @foreach($users as $user)<option value="{{ $user->id }}">{{ $user->name }} — {{ $user->email }}</option>@endforeach
            </select>
            <select name="scope_type" required class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                <option value="">Scope type</option>
                <option value="all">All authorized cases</option>
                <option value="station">Police station</option>
                <option value="region">Region</option>
            </select>
            <select name="scope_id" class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                <option value="">Scope ID (required for station or region)</option>
                @foreach($stations as $station)<option value="{{ $station->id }}">Station: {{ $station->name }}</option>@endforeach
                @foreach($regions as $region)<option value="{{ $region->id }}">Region: {{ $region->name }}</option>@endforeach
            </select>
            <select name="designation" class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                <option value="">No official designation (organizational scope only)</option>
                <option value="registering_officer">Registering Officer</option>
                <option value="in_charge">In-Charge</option>
                <option value="second_in_command">Second-in-Command</option>
                <option value="o_c">O/C</option>
                <option value="cmc">CMC</option>
            </select>
            <select name="active" required class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                <option value="1">Active</option>
                <option value="0">Inactive</option>
            </select>
            <div class="md:col-span-2 flex justify-end"><button class="rounded-lg bg-[#10243A] px-5 py-3 text-sm font-semibold text-white">Save Organizational Assignment</button></div>
        </form>
    </section>

    <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-bold text-[#10243A]">Configured Assignments</h2>
        <div class="mt-5 overflow-x-auto">
            <table class="w-full min-w-[760px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="px-4 py-3">User</th><th class="px-4 py-3">Designation</th><th class="px-4 py-3">Scope</th><th class="px-4 py-3">Scope ID</th><th class="px-4 py-3">Active</th></tr></thead>
                <tbody class="divide-y">
                    @forelse($assignments as $assignment)
                        <tr><td class="px-4 py-3">{{ $assignment->user?->name }}<br><span class="text-xs text-slate-500">{{ $assignment->user?->email }}</span></td><td class="px-4 py-3">{{ str($assignment->designation ?? 'organizational_scope_only')->headline() }}</td><td class="px-4 py-3">{{ str($assignment->scope_type)->headline() }}</td><td class="px-4 py-3">{{ $assignment->scope_id ?? '—' }}</td><td class="px-4 py-3">{{ $assignment->active ? 'Yes' : 'No' }}</td></tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">No organizational assignments configured.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
