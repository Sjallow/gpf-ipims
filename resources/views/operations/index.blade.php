@extends('layouts.app')

@section('title', 'Operations')
@section('breadcrumb', 'Police Operations / Operations')
@section('page-title', 'Operations Event Permits')
@section('page-description', 'Review event permit applications and coordinate approved public events.')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <form method="GET" class="flex items-center gap-2">
            <label for="status" class="text-sm font-semibold text-slate-700">Status</label>
            <select id="status" name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm" onchange="this.form.submit()">
                <option value="">All</option>
                @foreach (['submitted', 'commissioner_review', 'aig_review', 'aig_approved', 'clerk_review', 'approved', 'rejected'] as $option)
                    <option value="{{ $option }}" @selected($status === $option)>{{ ucwords(str_replace('_', ' ', $option)) }}</option>
                @endforeach
            </select>
        </form>
        <a href="{{ route('operations.public.apply') }}" target="_blank" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-[#10243A]">Public application form</a>
    </div>

    <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr><th class="px-5 py-3">Reference</th><th class="px-5 py-3">Event</th><th class="px-5 py-3">Date</th><th class="px-5 py-3">Venue</th><th class="px-5 py-3">Status</th><th class="px-5 py-3"></th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($permits as $permit)
                        <tr>
                            <td class="px-5 py-4 font-semibold">{{ $permit->reference }}</td>
                            <td class="px-5 py-4">{{ $permit->event_name }}<br><small class="text-slate-500">{{ $permit->applicant_name }}</small></td>
                            <td class="px-5 py-4">{{ $permit->starts_at->format('d M Y, H:i') }}</td>
                            <td class="px-5 py-4">{{ $permit->venue }}</td>
                            <td class="px-5 py-4">{{ ucwords(str_replace('_', ' ', $permit->status)) }}</td>
                            <td class="px-5 py-4"><a href="{{ route('operations.event-permits.show', $permit) }}" class="font-semibold text-blue-700">Open</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-8 text-center text-slate-500">No event permit requests found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
    <div class="mt-5">{{ $permits->links() }}</div>
@endsection
