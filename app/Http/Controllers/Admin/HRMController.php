<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\PersonnelDocument;
use App\Models\PersonnelProfile;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class HRMController extends Controller
{
    public function index(): View
    {
        $personnel = PersonnelProfile::with(['user', 'department'])
            ->orderByDesc('rank_level')
            ->orderBy('service_number')
            ->paginate(20);

        return view('admin.hrm.index', [
            'personnel' => $personnel,
            'ranks' => config('hrm.ranks'),
        ]);
    }

    public function create(): View
    {
        return view('admin.hrm.create', [
            'users' => User::whereDoesntHave('personnelProfile')->orderBy('name')->get(),
            'departments' => Department::where('status', 'active')->orderBy('name')->get(),
            'ranks' => config('hrm.ranks'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id', 'unique:personnel_profiles,user_id'],
            'service_number' => ['required', 'string', 'max:50', 'unique:personnel_profiles,service_number'],
            'name' => ['required', 'string', 'max:255'],
            'surname' => ['required', 'string', 'max:255'],
            'age' => ['required', 'integer', 'min:18', 'max:100'],
            'telephone' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:1000'],
            'date_of_enlistment' => ['required', 'date'],
            'rank' => ['required', 'string', Rule::in(array_column(config('hrm.ranks'), 'name'))],
            'regiment' => ['nullable', 'string', 'max:255'],
            'department_id' => ['nullable', 'integer', 'exists:departments,id'],
            'employment_status' => ['required', 'string', 'in:active,inactive,on_leave,suspended'],
            'document_type' => ['required_with:documents', 'nullable', 'string', 'max:100'],
            'document_title' => ['required_with:documents', 'nullable', 'string', 'max:255'],
            'documents' => ['sometimes', 'array'],
            'documents.*' => ['file', 'mimes:pdf,jpg,jpeg,png,tiff', 'max:51200'],
        ]);

        $rank = collect(config('hrm.ranks'))->firstWhere('name', $validated['rank']);

        $personnelProfile = PersonnelProfile::create([
            ...$validated,
            'rank_level' => $rank['level'],
        ]);

        if ($request->hasFile('documents')) {
            $this->storeDocuments($request, $personnelProfile);
        }

        return redirect()->route('admin.hrm.show', $personnelProfile)->with('success', 'Personnel profile registered successfully.');
    }

    public function show(PersonnelProfile $personnelProfile): View
    {
        $personnelProfile->load(['user', 'department', 'documents.uploader']);

        return view('admin.hrm.show', compact('personnelProfile'));
    }

    public function edit(PersonnelProfile $personnelProfile): View
    {
        $personnelProfile->load('user');

        return view('admin.hrm.edit', [
            'personnelProfile' => $personnelProfile,
            'users' => User::orderBy('name')->get(),
            'departments' => Department::where('status', 'active')->orderBy('name')->get(),
            'ranks' => config('hrm.ranks'),
        ]);
    }

    public function update(Request $request, PersonnelProfile $personnelProfile): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id', Rule::unique('personnel_profiles', 'user_id')->ignore($personnelProfile->id)],
            'service_number' => ['required', 'string', 'max:50', Rule::unique('personnel_profiles', 'service_number')->ignore($personnelProfile->id)],
            'name' => ['required', 'string', 'max:255'],
            'surname' => ['required', 'string', 'max:255'],
            'age' => ['required', 'integer', 'min:18', 'max:100'],
            'telephone' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:1000'],
            'date_of_enlistment' => ['required', 'date'],
            'rank' => ['required', 'string', Rule::in(array_column(config('hrm.ranks'), 'name'))],
            'regiment' => ['nullable', 'string', 'max:255'],
            'department_id' => ['nullable', 'integer', 'exists:departments,id'],
            'employment_status' => ['required', 'string', 'in:active,inactive,on_leave,suspended'],
        ]);

        $rank = collect(config('hrm.ranks'))->firstWhere('name', $validated['rank']);
        $personnelProfile->update([
            ...$validated,
            'rank_level' => $rank['level'],
        ]);

        return redirect()->route('admin.hrm.show', $personnelProfile)->with('success', 'Personnel profile updated successfully.');
    }

    public function destroy(PersonnelProfile $personnelProfile): RedirectResponse
    {
        foreach ($personnelProfile->documents as $document) {
            Storage::disk($document->disk)->delete($document->path);
        }

        $personnelProfile->delete();

        return redirect()->route('admin.hrm.index')->with('success', 'Personnel record deleted successfully.');
    }

    public function storeDocument(Request $request, PersonnelProfile $personnelProfile): RedirectResponse
    {
        $request->validate([
            'document_type' => ['required', 'string', 'max:100'],
            'document_title' => ['required', 'string', 'max:255'],
            'documents' => ['required', 'array', 'min:1'],
            'documents.*' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,tiff', 'max:51200'],
        ]);

        $this->storeDocuments($request, $personnelProfile);

        return redirect()->route('admin.hrm.show', $personnelProfile)->with('success', 'Officer documents stored successfully.');
    }

    public function downloadDocument(PersonnelProfile $personnelProfile, PersonnelDocument $document): StreamedResponse
    {
        abort_unless($document->personnel_profile_id === $personnelProfile->id, 404);

        return Storage::disk($document->disk)->download(
            $document->path,
            $document->original_name,
            ['Content-Type' => $document->mime_type ?: 'application/octet-stream'],
        );
    }

    public function destroyDocument(PersonnelProfile $personnelProfile, PersonnelDocument $document): RedirectResponse
    {
        abort_unless($document->personnel_profile_id === $personnelProfile->id, 404);

        Storage::disk($document->disk)->delete($document->path);
        $document->delete();

        return redirect()->route('admin.hrm.show', $personnelProfile)->with('success', 'Officer document removed.');
    }

    private function storeDocuments(Request $request, PersonnelProfile $personnelProfile): void
    {
        $files = $request->hasFile('documents')
            ? $request->file('documents')
            : ($request->hasFile('document') ? [$request->file('document')] : []);
        $type = $request->input('document_type', 'General');
        $title = $request->input('document_title');

        if (! is_array($files)) {
            $files = [$files];
        }

        foreach ($files as $index => $file) {
            $storedPath = $file->store("hrm/personnel/{$personnelProfile->id}", 'local');

            PersonnelDocument::create([
                'personnel_profile_id' => $personnelProfile->id,
                'document_type' => $type,
                'title' => $title ?: pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
                'original_name' => $file->getClientOriginalName(),
                'disk' => 'local',
                'path' => $storedPath,
                'mime_type' => $file->getMimeType(),
                'file_size' => $file->getSize(),
                'uploaded_by' => $request->user()->id,
            ]);
        }
    }
}
