@extends('layouts.app')

@section('title', 'Criminal Records Office')
@section('breadcrumb', 'Crime Management / Criminal Records Office')
@section('page-title', 'Criminal Records Office')
@section('page-description', 'Process Certificate of Character applications and prepare GPF letters.')

@section('content')
<div class="space-y-8">
    @if(session('success'))<div class="rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-700">{{ session('success') }}</div>@endif

    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white">
        <div class="border-b p-5"><h2 class="font-bold">Certificate Applications</h2></div>
        <table class="w-full min-w-[900px] text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="px-4 py-3">Reference</th><th class="px-4 py-3">Applicant</th><th class="px-4 py-3">Purpose</th><th class="px-4 py-3">Status</th><th class="px-4 py-3">Actions</th></tr></thead>
            <tbody class="divide-y">
                @forelse($applications as $application)
                    <tr>
                        <td class="px-4 py-3 font-semibold">{{ $application->reference_number }}</td>
                        <td class="px-4 py-3">{{ $application->full_name }}</td>
                        <td class="px-4 py-3">{{ $application->purpose }}</td>
                        <td class="px-4 py-3">{{ str($application->status)->headline() }}</td>
                        <td class="px-4 py-3">
                            <form method="POST" action="{{ route('criminal-records.applications.status', $application) }}" class="flex items-center gap-2">
                                @csrf @method('PATCH')
                                <select name="status" class="rounded border px-2 py-1">
                                    @foreach(['submitted','in-review','approved','rejected'] as $status)
                                        <option value="{{ $status }}" @selected($application->status === $status)>{{ str($status)->headline() }}</option>
                                    @endforeach
                                </select>
                                <button class="text-blue-600">Update</button>
                            </form>
                            @if($application->status === 'approved')
                                <form method="POST" action="{{ route('criminal-records.applications.issue', $application) }}" class="mt-2">
                                    @csrf
                                    <button class="text-green-700">Issue Certificate</button>
                                </form>
                            @elseif($application->status === 'issued')
                                <a href="{{ route('criminal-records.certificate', $application) }}" target="_blank" class="mt-2 block text-blue-700">View Certificate</a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-10 text-center text-slate-500">No applications.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-4">{{ $applications->links() }}</div>
    </div>

    <details class="rounded-xl border border-slate-200 bg-white">
        <summary class="cursor-pointer px-6 py-4 font-semibold">Create GPF Letter</summary>
        <form method="POST" action="{{ route('criminal-records.letters.store') }}" class="grid gap-4 border-t p-6 md:grid-cols-2">
            @csrf
            <div><label class="mb-1 block text-sm font-semibold">Recipient *</label><input name="recipient" required class="w-full rounded border px-3 py-2"></div>
            <div><label class="mb-1 block text-sm font-semibold">Letter Date *</label><input type="date" name="letter_date" value="{{ now()->toDateString() }}" required class="w-full rounded border px-3 py-2"></div>
            <div class="md:col-span-2"><label class="mb-1 block text-sm font-semibold">Subject *</label><input name="subject" required class="w-full rounded border px-3 py-2"></div>
            <div class="md:col-span-2"><label class="mb-1 block text-sm font-semibold">Letter Body *</label><textarea name="body" rows="8" required class="w-full rounded border px-3 py-2"></textarea></div>
            <div><label class="mb-1 block text-sm font-semibold">Prepared By</label><input name="prepared_by" class="w-full rounded border px-3 py-2"></div>
            <div><label class="mb-1 block text-sm font-semibold">Signed By</label><input name="signed_by" class="w-full rounded border px-3 py-2"></div>
            <div class="md:col-span-2 flex justify-end"><button class="rounded bg-[#10243A] px-5 py-3 font-semibold text-white">Create Letter</button></div>
        </form>
    </details>
</div>
@endsection
