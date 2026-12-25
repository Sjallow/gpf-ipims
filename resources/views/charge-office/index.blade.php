@extends('layouts.app')

@section('title', 'Electronic Occurrence Book')
@section('breadcrumb', 'Police Stations / Charge Office')
@section('page-title', 'Electronic Occurrence Book')
@section('page-description', 'Register reports and maintain a numbered station register.')

@section('content')
    <div class="mb-6 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">
        Training pilot: synthetic records only. Official operational rules are not approved.
    </div>

    <section class="mb-6 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
        <form method="GET" action="{{ route('admin.charge-office.index') }}" class="flex flex-wrap items-end gap-3">
            <div class="min-w-64 flex-1">
                <label for="station" class="mb-2 block text-sm font-semibold text-slate-700">View Charge Office by registered station</label>
                <select id="station" name="station" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                    <option value="">All registered stations</option>
                    @foreach ($stations as $station)
                        <option value="{{ $station->id }}" @selected(request('station') == $station->id)>
                            {{ $station->name }} ({{ $station->code }}{{ $station->status !== 'active' ? ', inactive' : '' }})
                        </option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="rounded-lg bg-[#10243A] px-4 py-2.5 text-sm font-semibold text-white">View station register</button>
        </form>
        @if ($selectedStation)
            <p class="mt-3 text-sm text-slate-600">Selected station: <span class="font-semibold">{{ $selectedStation->name }} ({{ $selectedStation->code }})</span></p>
        @endif
    </section>

    <div class="grid gap-6 xl:grid-cols-[380px_minmax(0,1fr)]">
        <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-bold text-[#10243A]">Register occurrence</h2>

            <form class="mt-5 space-y-5">
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">Police station</label>
                    <select name="police_station_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                        <option value="">Select registered station</option>
                        @foreach ($stations as $station)
                            <option value="{{ $station->id }}" @selected(request('station') == $station->id)>
                                {{ $station->name }} ({{ $station->code }}{{ $station->status !== 'active' ? ', inactive' : '' }})
                            </option>
                        @endforeach
                    </select>
                    @if ($stations->isEmpty())
                        <p class="mt-2 text-xs text-amber-700">No registered police stations are available.</p>
                    @endif
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">Incident category</label>
                    <select class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                        <option>Theft</option>
                        <option>Property damage</option>
                        <option>Other / unclassified</option>
                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">Incident date and time (GMT, if known)</label>
                    <input type="datetime-local" value="2026-12-24T09:10" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">Complaint / occurrence summary</label>
                    <textarea rows="5" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">Training example: a demo complainant reported a missing mobile phone.</textarea>
                </div>

                <button type="button" class="w-full rounded-lg bg-[#10243A] px-4 py-3 text-sm font-semibold text-white">
                    Register and generate OB number
                </button>
            </form>
        </section>

        <section class="min-w-0 rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 px-6 py-5">
                <h2 class="text-lg font-bold text-[#10243A]">Registered occurrences</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[680px] text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-6 py-3 font-semibold">Station</th>
                            <th class="px-6 py-3 font-semibold">OB number</th>
                            <th class="px-6 py-3 font-semibold">Category</th>
                            <th class="px-6 py-3 font-semibold">Reported (GMT)</th>
                            <th class="px-6 py-3 font-semibold">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <tr>
                            <td class="px-6 py-4">Serekunda</td>
                            <td class="px-6 py-4 font-semibold text-[#10243A]">OB/SRK/2026/00125</td>
                            <td class="px-6 py-4">Theft</td>
                            <td class="px-6 py-4">24 Dec 2026, 09:15</td>
                            <td class="px-6 py-4"><span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">Registered</span></td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4">Serekunda</td>
                            <td class="px-6 py-4 font-semibold text-[#10243A]">OB/SRK/2026/00124</td>
                            <td class="px-6 py-4">Property damage</td>
                            <td class="px-6 py-4">24 Dec 2026, 08:45</td>
                            <td class="px-6 py-4"><span class="rounded-full bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-700">Case</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
