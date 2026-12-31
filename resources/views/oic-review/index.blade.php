@extends('layouts.app')

@section('title', 'OIC Review Dashboard')
@section('breadcrumb', 'Police Operations / CID / OIC Review')
@section('page-title', 'OIC Review Dashboard')
@section('page-description', 'Cases awaiting OIC review and supervisory decision.')

@section('content')
<div class="space-y-6">
    <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h2 class="text-lg font-bold text-[#10243A]">Cases Awaiting OIC Review</h2>
                <p class="mt-2 text-sm text-slate-500">Only submitted case-file versions assigned to your OIC account are shown. Super Administrators can view all receiving OIC assignments.</p>
            </div>
            <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-900">{{ $awaiting->count() }} awaiting</span>
        </div>
        <div class="mt-5 overflow-x-auto">
            <table class="w-full min-w-[900px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Case</th>
                        <th class="px-4 py-3">Submitting officer</th>
                        <th class="px-4 py-3">Receiving OIC</th>
                        <th class="px-4 py-3">Submitted</th>
                        <th class="px-4 py-3">Case-file hash</th>
                        <th class="px-4 py-3">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($awaiting as $submission)
                        <tr>
                            <td class="px-4 py-3">
                                <p class="font-semibold text-[#10243A]">{{ $submission->case->case_number }}</p>
                                <p class="text-xs text-slate-500">{{ $submission->case->title }}</p>
                            </td>
                            <td class="px-4 py-3">{{ $submission->submitter?->name ?? '—' }}</td>
                            <td class="px-4 py-3">{{ $submission->receivingOic?->name ?? '—' }}</td>
                            <td class="px-4 py-3">{{ $submission->submitted_at->format('Y-m-d H:i') }}</td>
                            <td class="px-4 py-3 font-mono text-xs">{{ substr($submission->case_file_hash['hash'] ?? '', 0, 16) }}…</td>
                            <td class="px-4 py-3">
                                <div class="flex flex-wrap gap-2">
                                    <a href="{{ route('cid.cases.show', ['case' => $submission->case, 'tab' => 'oic']) }}" class="rounded-lg bg-[#10243A] px-4 py-2 text-xs font-semibold text-white">Review Case</a>
                                    <a href="{{ route('cid.submissions.case-file.pdf', $submission) }}" target="_blank" class="rounded-lg border border-[#10243A] px-4 py-2 text-xs font-semibold text-[#10243A]">PDF</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-10 text-center text-slate-500">No cases are awaiting OIC review.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
