<?php

namespace App\Http\Controllers;

use App\Models\CharacterCertificateApplication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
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

        return view('criminal-records.index', compact('applications'));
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

    public function downloadCertificate(CharacterCertificateApplication $application): Response
    {
        $html = view('criminal-records.certificate', [
            'application' => $application,
            'downloadMode' => true,
        ])->render();

        $safeReference = preg_replace('/[^A-Za-z0-9_-]/', '-', $application->reference_number);
        $filename = 'certificate-'.$safeReference.'.html';

        return response($html, 200, [
            'Content-Type' => 'text/html; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }
}
