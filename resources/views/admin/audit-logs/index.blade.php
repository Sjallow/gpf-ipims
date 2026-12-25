@extends('layouts.app')

@section('title', 'Audit Logs')
@section('breadcrumb', 'Administration / Audit Logs')
@section('page-title', 'System Audit Logs')
@section('page-description', 'Traceable record of system operations, authentication and page activity.')

@section('content')
    <section class="rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-6 py-5">
            <form method="GET" action="{{ route('admin.audit-logs.index') }}" class="flex flex-wrap items-end gap-3">
                <div class="min-w-64 flex-1">
                    <label for="search" class="mb-2 block text-sm font-semibold text-slate-700">Search</label>
                    <input id="search" name="search" value="{{ request('search') }}" placeholder="Action, module or reason" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                </div>
                <div>
                    <label for="action" class="mb-2 block text-sm font-semibold text-slate-700">Action</label>
                    <input id="action" name="action" value="{{ request('action') }}" placeholder="GET, POST, LOGIN" class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                </div>
                <button type="submit" class="rounded-lg bg-[#10243A] px-4 py-2.5 text-sm font-semibold text-white">Filter</button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[980px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-6 py-3 font-semibold">Timestamp</th>
                        <th class="px-6 py-3 font-semibold">User</th>
                        <th class="px-6 py-3 font-semibold">Action</th>
                        <th class="px-6 py-3 font-semibold">Module / Route</th>
                        <th class="px-6 py-3 font-semibold">Reason</th>
                        <th class="px-6 py-3 font-semibold">IP address</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($logs as $log)
                        <tr>
                            <td class="whitespace-nowrap px-6 py-4 text-slate-600">{{ $log->created_at?->format('Y-m-d H:i:s') }}</td>
                            <td class="px-6 py-4">
                                @if ($log->user)
                                    <p class="font-semibold text-[#10243A]">{{ $log->user->name }}</p>
                                    <p class="text-xs text-slate-500">{{ $log->user->email }}</p>
                                @else
                                    <span class="text-slate-400">System / unauthenticated</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 font-semibold">{{ $log->action }}</td>
                            <td class="max-w-sm truncate px-6 py-4" title="{{ $log->module }}">{{ $log->module }}</td>
                            <td class="max-w-sm px-6 py-4 text-slate-600">{{ $log->reason }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $log->ip_address }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-slate-400">No audit records found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($logs->hasPages())
            <div class="border-t border-slate-200 px-6 py-4">
                {{ $logs->links() }}
            </div>
        @endif
    </section>
@endsection
