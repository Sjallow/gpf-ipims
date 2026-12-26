@extends('layouts.app')

@section('title', 'Evidence Management')
@section('breadcrumb', 'CID / Investigation / Evidence Management')
@section('page-title', 'Evidence & Exhibit Registry')
@section('page-description', 'Register and view evidence connected to police cases.')

@section('content')
<div class="space-y-6">
    @if(session('success'))
        <div class="rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-700">{{ session('success') }}</div>
    @endif

    <div class="flex flex-wrap items-end justify-between gap-4">
        <form method="GET" class="flex items-end gap-3">
            <div>
                <label class="mb-1 block text-xs font-semibold text-slate-600">Filter by case</label>
                <select name="case_id" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="">All cases</option>
                    @foreach($cases as $case)
                        <option value="{{ $case->id }}" @selected((string) request('case_id') === (string) $case->id)>
                            {{ $case->case_number }} - {{ $case->title }}
                        </option>
                    @endforeach
                </select>
            </div>
            <button class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold">Filter</button>
        </form>

        @if(auth()->user()->hasPermission('evidence.create'))
            <a href="{{ route('evidence.create') }}" class="rounded-lg bg-[#10243A] px-5 py-3 text-sm font-semibold text-white">
                + Register Evidence
            </a>
        @endif
    </div>

    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-4 py-3">Exhibit</th>
                    <th class="px-4 py-3">Case</th>
                    <th class="px-4 py-3">Type</th>
                    <th class="px-4 py-3">Storage</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($evidences as $evidence)
                    <tr>
                        <td class="px-4 py-3">
                            <p class="font-semibold">{{ $evidence->exhibit_number }}</p>
                            <p class="text-xs text-slate-500">{{ $evidence->name }}</p>
                        </td>
                        <td class="px-4 py-3">{{ $evidence->case?->case_number }}</td>
                        <td class="px-4 py-3">{{ $evidence->evidence_type }}</td>
                        <td class="px-4 py-3">{{ $evidence->storage_location ?? '—' }}</td>
                        <td class="px-4 py-3">{{ ucfirst($evidence->status) }}</td>
                        <td class="px-4 py-3 text-right">
                            @foreach($evidence->attachments ?? [] as $attachment)
                                <a href="{{ asset('storage/'.$attachment) }}" target="_blank" class="mr-3 text-blue-600">View file {{ $loop->iteration }}</a>
                            @endforeach
                            @if(auth()->user()->hasPermission('evidence.delete'))
                                <form method="POST" action="{{ route('evidence.destroy', $evidence) }}" class="inline" onsubmit="return confirm('Delete this evidence/exhibit?')">
                                    @csrf @method('DELETE')
                                    <button class="text-red-600">Delete</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-10 text-center text-slate-500">No evidence or exhibits registered.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $evidences->links() }}
</div>
@endsection
