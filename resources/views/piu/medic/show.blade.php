@extends('layouts.app')

@section('title', 'Patient Record')
@section('page-title', $patient->name)
@section('page-description', 'Patient information, consultations and treatment history.')

@section('content')
    @if (session('success'))<div class="mb-5 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ session('success') }}</div>@endif

    <div class="grid gap-6 lg:grid-cols-2">
        <section class="theme-card rounded-2xl p-6">
            <h2 class="font-bold text-[#10243A]">Patient details</h2>
            <dl class="mt-4 grid gap-3 sm:grid-cols-2 text-sm">
                <div><dt class="text-slate-500">Patient number</dt><dd class="font-semibold">{{ $patient->patient_number }}</dd></div>
                <div><dt class="text-slate-500">Date of birth</dt><dd class="font-semibold">{{ $patient->date_of_birth?->format('d M Y') ?: '—' }}</dd></div>
                <div><dt class="text-slate-500">Sex</dt><dd class="font-semibold">{{ $patient->sex ? str($patient->sex)->headline() : '—' }}</dd></div>
                <div><dt class="text-slate-500">Telephone</dt><dd class="font-semibold">{{ $patient->telephone ?: '—' }}</dd></div>
                <div class="sm:col-span-2"><dt class="text-slate-500">Allergies</dt><dd class="font-semibold">{{ $patient->allergies ?: '—' }}</dd></div>
                <div class="sm:col-span-2"><dt class="text-slate-500">Medical notes</dt><dd class="font-semibold">{{ $patient->medical_notes ?: '—' }}</dd></div>
            </dl>
        </section>

        <section class="theme-card rounded-2xl p-6">
            <h2 class="font-bold text-[#10243A]">Record visit</h2>
            <form method="POST" action="{{ route('piu.medic.visits.store', $patient) }}" class="mt-4 space-y-3">
                @csrf
                <div class="grid gap-3 sm:grid-cols-2">
                    <div><label class="mb-1 block text-sm font-semibold">Visit date/time</label><input type="datetime-local" name="visited_at" required value="{{ now()->format('Y-m-d\TH:i') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
                    <div><label class="mb-1 block text-sm font-semibold">Visit type</label><select name="visit_type" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"><option value="consultation">Consultation</option><option value="emergency">Emergency</option><option value="follow_up">Follow-up</option><option value="screening">Screening</option></select></div>
                </div>
                <div><label class="mb-1 block text-sm font-semibold">Complaint</label><textarea name="complaint" rows="2" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea></div>
                <div><label class="mb-1 block text-sm font-semibold">Diagnosis</label><textarea name="diagnosis" rows="2" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea></div>
                <div><label class="mb-1 block text-sm font-semibold">Treatment</label><textarea name="treatment" rows="2" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea></div>
                <div><label class="mb-1 block text-sm font-semibold">Prescription</label><textarea name="prescription" rows="2" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea></div>
                <button class="rounded-lg bg-[#10243A] px-4 py-2 text-sm font-semibold text-white">Save Visit</button>
            </form>
        </section>
    </div>

    <section class="theme-card mt-6 rounded-2xl p-6">
        <h2 class="font-bold text-[#10243A]">Visit history</h2>
        <div class="mt-4 divide-y divide-slate-100">
            @forelse ($patient->visits as $visit)
                <div class="py-4 text-sm"><p class="font-semibold">{{ str($visit->visit_type)->headline() }} · {{ $visit->visited_at->format('d M Y H:i') }}</p><p class="mt-1 text-slate-600">{{ $visit->diagnosis ?: $visit->complaint ?: 'No clinical summary recorded.' }}</p></div>
            @empty
                <p class="py-4 text-sm text-slate-500">No visits recorded.</p>
            @endforelse
        </div>
    </section>
@endsection
