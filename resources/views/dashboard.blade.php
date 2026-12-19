@extends('layouts.app')

@section('title', 'Dashboard')
@section('breadcrumb', 'Dashboard')
@section('page-title', 'Command Dashboard')
@section('page-description', 'Welcome to the Gambia Police Force Integrated Police Information Management System.')

@section('content')

    <!-- Welcome panel -->
    <div class="mb-8 rounded-xl bg-[#10243A] p-7 text-white shadow-lg">
        <p class="text-sm text-slate-300">Welcome back,</p>

        <h2 class="mt-2 text-2xl font-bold">
            {{ auth()->user()->name }}
        </h2>

        <p class="mt-2 text-sm text-slate-300">
            You are successfully authenticated on the GPF-IPIMS platform.
        </p>

        <div class="mt-5 inline-flex rounded-md bg-[#C49A45] px-4 py-2 text-xs font-semibold text-[#10243A]">
            SYSTEM ACCESS ACTIVE
        </div>
    </div>

    <!-- Statistics -->
    <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">

        @php
            $statistics = [
                ['title' => 'Registered Cases', 'value' => '—', 'description' => 'Case records'],
                ['title' => 'Pending Investigations', 'value' => '—', 'description' => 'Awaiting action'],
                ['title' => 'Traffic Incidents', 'value' => '—', 'description' => 'Recorded incidents'],
                ['title' => 'Police Stations', 'value' => '—', 'description' => 'Registered stations'],
            ];
        @endphp

        @foreach ($statistics as $stat)
            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-sm font-medium text-slate-500">
                    {{ $stat['title'] }}
                </p>

                <h3 class="mt-4 text-3xl font-bold text-[#10243A]">
                    {{ $stat['value'] }}
                </h3>

                <p class="mt-2 text-xs text-slate-400">
                    {{ $stat['description'] }}
                </p>
            </div>
        @endforeach

    </div>

    <!-- Main dashboard panels -->
    <div class="mt-8 grid gap-6 xl:grid-cols-3">

        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm xl:col-span-2">
            <h3 class="text-lg font-bold text-[#10243A]">
                Institutional Overview
            </h3>

            <p class="mt-2 text-sm text-slate-500">
                This section will display verified institutional statistics,
                operational summaries and departmental performance.
            </p>

            <div class="mt-6 flex h-48 items-center justify-center rounded-lg border border-dashed border-slate-300 bg-slate-50">
                <p class="text-sm text-slate-400">
                    Analytics dashboard will be implemented here.
                </p>
            </div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-bold text-[#10243A]">
                System Information
            </h3>

            <div class="mt-5 space-y-4 text-sm">
                <div class="flex justify-between">
                    <span class="text-slate-500">System</span>
                    <span class="font-semibold">GPF-IPIMS</span>
                </div>

                <div class="flex justify-between">
                    <span class="text-slate-500">Environment</span>
                    <span class="font-semibold">Development</span>
                </div>

                <div class="flex justify-between">
                    <span class="text-slate-500">Authentication</span>
                    <span class="font-semibold text-green-600">Active</span>
                </div>

                <div class="flex justify-between">
                    <span class="text-slate-500">Access level</span>
                    <span class="font-semibold">Authorized</span>
                </div>
            </div>
        </div>

    </div>

@endsection
