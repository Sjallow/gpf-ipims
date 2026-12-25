@extends('layouts.app')

@section('title', 'PIU Clerk Office')
@section('breadcrumb', 'PIU Headquarters / Clerk Office')
@section('page-title', 'PIU Clerk Office')
@section('page-description', 'Correspondence, records and administrative coordination.')

@section('content')
    <div class="grid gap-6 xl:grid-cols-[360px_minmax(0,1fr)]">
        <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-bold text-[#10243A]">Register administrative item</h2>
            <form class="mt-5 space-y-4">
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">Item type</label>
                    <select class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                        <option>Correspondence</option>
                        <option>Report</option>
                        <option>Administrative record</option>
                    </select>
                </div>
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">Subject / reference</label>
                    <input type="text" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                </div>
                <button type="button" class="w-full rounded-lg bg-[#10243A] px-4 py-3 text-sm font-semibold text-white">Register item</button>
            </form>
        </section>

        <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-bold text-[#10243A]">Recent clerk office records</h2>
            <div class="mt-5 rounded-lg border border-dashed border-slate-300 bg-slate-50 py-16 text-center text-sm text-slate-400">
                No records are currently available.
            </div>
        </section>
    </div>
@endsection
