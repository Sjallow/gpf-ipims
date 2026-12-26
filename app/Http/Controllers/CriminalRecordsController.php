<?php

namespace App\Http\Controllers;

use App\Models\CharacterCertificateApplication;
use App\Models\GpfLetter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CriminalRecordsController extends Controller
{
    public function publicApply(): View
    {
        return view('criminal-records.public-apply');
    }

    public function storePublicApplication(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'date_of_birth' => ['required', 'date', 'before:today'],
            'place_of_birth' => ['nullable', 'string', 'max:255'],
            'nationality' => ['required', 'string', 'max:100'],
            'national_id' => ['nullable', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['required', 'string', 'max:2000'],
            'purpose' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:3000'],
        ]);

        $application = CharacterCertificateApplication::create([
            ...$validated,
            'reference_number' => 'CRC/'.now()->format('Y').'/'.str_pad((string) (CharacterCertificateApplication::count() + 1), 5, '0', STR_PAD_LEFT),
        ]);

        return redirect()
            ->route('criminal-records.public.apply')
            ->with('application_reference', $application->reference_number);
    }

    public function index(): View
    {
        $applications = CharacterCertificateApplication::latest()->paginate(20);
        $letters = GpfLetter::latest()->limit(10)->get();

        return view('criminal-records.index', compact('applications', 'letters'));
    }

    public function updateStatus(Request $request, CharacterCertificateApplication $application): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:submitted,in-review,approved,rejected'],
            'processing_notes' => ['nullable', 'string', 'max:3000'],
        ]);

        $application->update([
            ...$validated,
            'processed_by' => $request->user()->id,
        ]);

        return back()->with('success', 'Application status updated.');
    }

    public function issue(Request $request, CharacterCertificateApplication $application): RedirectResponse
    {
        $application->update([
            'status' => 'issued',
            'issued_at' => now(),
            'issued_by' => $request->user()->id,
        ]);

        return redirect()
            ->route('criminal-records.certificate', $application)
            ->with('success', 'Certificate issued.');
    }

    public function certificate(CharacterCertificateApplication $application): View
    {
        return view('criminal-records.certificate', compact('application'));
    }

    public function storeLetter(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'recipient' => ['required', 'string', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'letter_date' => ['required', 'date'],
            'body' => ['required', 'string', 'max:10000'],
            'prepared_by' => ['nullable', 'string', 'max:255'],
            'signed_by' => ['nullable', 'string', 'max:255'],
        ]);

        $letter = GpfLetter::create([
            ...$validated,
            'reference_number' => 'GPF/'.now()->format('Y').'/'.str_pad((string) (GpfLetter::count() + 1), 5, '0', STR_PAD_LEFT),
            'created_by' => $request->user()->id,
        ]);

        return redirect()->route('criminal-records.letter', $letter);
    }

    public function letter(GpfLetter $letter): View
    {
        return view('criminal-records.letter', compact('letter'));
    }
}
