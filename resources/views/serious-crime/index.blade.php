@extends('layouts.app')

@section('title', 'Serious Crime Unit')
@section('breadcrumb', 'Crime Management / Serious Crime Unit')
@section('page-title', 'Serious Crime Unit')
@section('page-description', 'Management of cases categorized as Serious Crime.')

@section('content')
<div class="space-y-6">
    @if(session('success'))
        <div class="rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-700">{{ session('success') }}</div>
    @endif

    @if(auth()->user()->hasPermission('cases.create'))
        <details class="rounded-xl border border-slate-200 bg-white">
            <summary class="cursor-pointer px-6 py-4 font-semibold text-[#10243A]">Register Serious Crime</summary>
            <form method="POST" action="{{ route('serious-crime.cases.store') }}" class="grid gap-4 border-t border-slate-200 p-6 md:grid-cols-2">
                @csrf
                <div>
                    <label class="mb-2 block text-sm font-semibold">Case title *</label>
                    <input name="title" value="{{ old('title') }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-semibold">Region *</label>
                    <select name="region_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
                        <option value="">Select region</option>
                        @foreach($regions as $region)
                            <option value="{{ $region->id }}" @selected((string) old('region_id') === (string) $region->id)>{{ $region->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-2 block text-sm font-semibold">Investigating officer *</label>
                    <input name="investigating_officer" value="{{ old('investigating_officer') }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-semibold">Category</label>
                    <input value="Serious Crime" readonly class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-slate-500">
                </div>
                <div class="md:col-span-2">
                    <label class="mb-2 block text-sm font-semibold">Summary *</label>
                    <textarea name="summary" required rows="4" class="w-full rounded-lg border border-slate-300 px-3 py-2">{{ old('summary') }}</textarea>
                </div>
                <div class="md:col-span-2 flex justify-end">
                    <button class="rounded-lg bg-[#10243A] px-5 py-3 text-sm font-semibold text-white">Register Serious Crime</button>
                </div>
            </form>
        </details>
    @endif

    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white">
        <table class="w-full min-w-[760px] text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-6 py-3">Case number</th>
                    <th class="px-6 py-3">Title</th>
                    <th class="px-6 py-3">Officer</th>
                    <th class="px-6 py-3">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($cases as $case)
                    <tr>
                        <td class="px-6 py-4 font-semibold">{{ $case->case_number }}</td>
                        <td class="px-6 py-4">{{ $case->title }}</td>
                        <td class="px-6 py-4">{{ $case->investigating_officer }}</td>
                        <td class="px-6 py-4">{{ str($case->status)->headline() }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-6 py-10 text-center text-slate-500">No serious crime cases registered.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
