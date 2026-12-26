@extends('layouts.app')

@section('title', 'Medic Center')
@section('page-title', 'Medic Center')
@section('page-description', 'Hospital and patient management for PIU personnel and visitors.')

@section('content')
    @if (session('success'))
        <div class="mb-5 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ session('success') }}</div>
    @endif

    <div class="mb-6 grid gap-4 md:grid-cols-3">
        <div class="theme-card rounded-2xl p-5"><p class="text-xs font-semibold uppercase text-slate-500">Patients</p><p class="mt-2 text-3xl font-bold text-[#10243A]">{{ $patients->total() }}</p></div>
        <div class="theme-card rounded-2xl p-5"><p class="text-xs font-semibold uppercase text-slate-500">Visits today</p><p class="mt-2 text-3xl font-bold text-[#10243A]">{{ $todayVisits }}</p></div>
        <div class="theme-card rounded-2xl p-5"><p class="text-xs font-semibold uppercase text-slate-500">Center</p><p class="mt-2 text-lg font-bold text-[#10243A]">PIU Medic</p></div>
    </div>

    <section class="theme-card mb-6 rounded-2xl p-6">
        <h2 class="font-bold text-[#10243A]">Register patient</h2>
        <form method="POST" action="{{ route('piu.medic.patients.store') }}" class="mt-4 grid gap-4 md:grid-cols-2">
            @csrf
            <div><label class="mb-1 block text-sm font-semibold">Patient name</label><input name="name" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
            <div><label class="mb-1 block text-sm font-semibold">Date of birth</label><input type="date" name="date_of_birth" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
            <div><label class="mb-1 block text-sm font-semibold">Sex</label><select name="sex" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"><option value="">Not specified</option><option value="male">Male</option><option value="female">Female</option><option value="other">Other</option></select></div>
            <div><label class="mb-1 block text-sm font-semibold">Telephone</label><input name="telephone" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
            <div class="md:col-span-2"><label class="mb-1 block text-sm font-semibold">Address</label><textarea name="address" rows="2" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea></div>
            <div><label class="mb-1 block text-sm font-semibold">Allergies</label><textarea name="allergies" rows="2" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea></div>
            <div><label class="mb-1 block text-sm font-semibold">Medical notes</label><textarea name="medical_notes" rows="2" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea></div>
            <div class="md:col-span-2"><button class="rounded-lg bg-[#10243A] px-4 py-2 text-sm font-semibold text-white">Register Patient</button></div>
        </form>
    </section>

    <section class="theme-card overflow-hidden rounded-2xl">
        <div class="border-b border-slate-200 p-5"><h2 class="font-bold text-[#10243A]">Patient registry</h2></div>
        <div class="overflow-x-auto"><table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="px-5 py-3">Patient</th><th class="px-5 py-3">Number</th><th class="px-5 py-3">Telephone</th><th class="px-5 py-3">Visits</th><th class="px-5 py-3"></th></tr></thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($patients as $patient)
                    <tr><td class="px-5 py-3 font-semibold">{{ $patient->name }}</td><td class="px-5 py-3">{{ $patient->patient_number }}</td><td class="px-5 py-3">{{ $patient->telephone ?: '—' }}</td><td class="px-5 py-3">{{ $patient->visits_count }}</td><td class="px-5 py-3"><a href="{{ route('piu.medic.patients.show', $patient) }}" class="font-semibold text-blue-700">Open</a></td></tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-10 text-center text-slate-500">No patients registered.</td></tr>
                @endforelse
            </tbody>
        </table></div>
        @if ($patients->hasPages())<div class="border-t p-4">{{ $patients->links() }}</div>@endif
    </section>
@endsection
