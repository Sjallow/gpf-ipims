<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\PersonnelDocument;
use App\Models\PersonnelPosting;
use App\Models\PersonnelProfile;
use App\Models\PersonnelPromotion;
use App\Models\PolicePost;
use App\Models\PoliceStation;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class HRMController extends Controller
{
    public function index(): View
    {
        $personnelQuery = PersonnelProfile::with(['user', 'department', 'policeStation', 'policePost'])
            ->orderByDesc('rank_level')
            ->orderBy('service_number');

        if ($departmentId = $this->hrmOfficerDepartmentId(request())) {
            $personnelQuery->where('department_id', $departmentId);
        }

        $personnel = $personnelQuery->paginate(20);
        $departmentId = $this->hrmOfficerDepartmentId(request());
        $duePromotionsQuery = PersonnelPromotion::with('personnelProfile')
            ->where('status', 'due')
            ->whereHas('personnelProfile', fn ($query) => $departmentId ? $query->where('department_id', $departmentId) : $query)
            ->orderBy('due_date')
            ->limit(10);
        $pendingPostingsQuery = PersonnelPosting::with(['personnelProfile', 'toStation', 'toPost'])
            ->where('status', 'pending')
            ->whereHas('personnelProfile', fn ($query) => $departmentId ? $query->where('department_id', $departmentId) : $query)
            ->orderBy('effective_date')
            ->limit(10);
        $promotionCycleQuery = PersonnelProfile::with(['department', 'policeStation', 'policePost'])
            ->whereNotNull('next_promotion_due_date')
            ->whereDate('next_promotion_due_date', '<=', now()->toDateString())
            ->when($departmentId, fn ($query) => $query->where('department_id', $departmentId))
            ->orderBy('next_promotion_due_date')
            ->limit(10);

        return view('admin.hrm.index', [
            'personnel' => $personnel,
            'ranks' => config('hrm.ranks'),
            'duePromotions' => $duePromotionsQuery->get(),
            'pendingPostings' => $pendingPostingsQuery->get(),
            'promotionCycleDue' => $promotionCycleQuery->get(),
        ]);
    }

    public function create(): View
    {
        $departmentId = $this->hrmOfficerDepartmentId(request());
        $departments = Department::where('status', 'active')
            ->when($departmentId, fn ($query) => $query->whereKey($departmentId))
            ->orderBy('name')
            ->get();

        return view('admin.hrm.create', [
            'users' => User::whereDoesntHave('personnelProfile')->orderBy('name')->get(),
            'departments' => $departments,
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
            'promotion_date' => ['nullable', 'date'],
            'regiment' => ['nullable', 'string', 'max:255'],
            'department_id' => ['nullable', 'integer', 'exists:departments,id'],
            'employment_status' => ['required', 'string', 'in:active,inactive,on_leave,suspended'],
            'profile_picture' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'document_type' => ['required_with:documents', 'nullable', 'string', 'max:100'],
            'document_title' => ['required_with:documents', 'nullable', 'string', 'max:255'],
            'documents' => ['sometimes', 'array'],
            'documents.*' => ['file', 'mimes:pdf,jpg,jpeg,png,tiff', 'max:51200'],
        ]);

        $rank = collect(config('hrm.ranks'))->firstWhere('name', $validated['rank']);
        if ($departmentId = $this->hrmOfficerDepartmentId($request)) {
            $validated['department_id'] = $departmentId;
        }
        $validated['next_promotion_due_date'] = ! empty($validated['promotion_date'])
            ? Carbon::parse($validated['promotion_date'])->addYears(3)->toDateString()
            : null;

        unset($validated['profile_picture']);
        $personnelProfile = PersonnelProfile::create([
            ...$validated,
            'rank_level' => $rank['level'],
        ]);
        $profilePicture = $request->file('profile_picture');
        if ($profilePicture) {
            $personnelProfile->update([
                'profile_picture' => $profilePicture->store("hrm/personnel/{$personnelProfile->id}/profile", 'public'),
            ]);
        }

        if ($request->hasFile('documents')) {
            $this->storeDocuments($request, $personnelProfile);
        }

        return redirect()->route('admin.hrm.show', $personnelProfile)->with('success', 'Personnel profile registered successfully.');
    }

    public function show(PersonnelProfile $personnelProfile): View
    {
        $this->authorizeHrmOfficerRecord(request(), $personnelProfile);
        $personnelProfile->load([
            'user',
            'department',
            'documents.uploader',
            'policeStation',
            'policePost',
            'promotions' => fn ($query) => $query->latest(),
            'postings' => fn ($query) => $query->with(['toStation', 'toPost'])->latest(),
        ]);

        return view('admin.hrm.show', [
            'personnelProfile' => $personnelProfile,
            'ranks' => config('hrm.ranks'),
            'stations' => PoliceStation::where('status', 'active')->orderBy('name')->get(),
            'posts' => PolicePost::where('status', 'active')->with('policeStation')->orderBy('name')->get(),
        ]);
    }

    public function selfProfile(Request $request): View
    {
        $personnelProfile = $request->user()->personnelProfile;
        abort_unless($personnelProfile, 404);
        $personnelProfile->load([
            'user',
            'department',
            'documents.uploader',
            'policeStation',
            'policePost',
            'promotions' => fn ($query) => $query->latest(),
            'postings' => fn ($query) => $query->with(['toStation', 'toPost'])->latest(),
        ]);

        return view('admin.hrm.show', [
            'personnelProfile' => $personnelProfile,
            'ranks' => config('hrm.ranks'),
            'stations' => PoliceStation::where('status', 'active')->orderBy('name')->get(),
            'posts' => PolicePost::where('status', 'active')->with('policeStation')->orderBy('name')->get(),
        ]);
    }

    public function storePromotion(Request $request, PersonnelProfile $personnelProfile): RedirectResponse
    {
        $this->authorizeHrmOfficerRecord($request, $personnelProfile);
        $validated = $request->validate([
            'to_rank' => ['required', 'string', Rule::in(array_column(config('hrm.ranks'), 'name'))],
            'due_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $fromRank = collect(config('hrm.ranks'))->firstWhere('name', $personnelProfile->rank);
        $toRank = collect(config('hrm.ranks'))->firstWhere('name', $validated['to_rank']);

        abort_unless($fromRank && $toRank && $toRank['level'] > $fromRank['level'], 422, 'The proposed rank must be higher than the current rank.');

        PersonnelPromotion::create([
            'personnel_profile_id' => $personnelProfile->id,
            'from_rank' => $personnelProfile->rank,
            'from_rank_level' => $personnelProfile->rank_level,
            'to_rank' => $toRank['name'],
            'to_rank_level' => $toRank['level'],
            'due_date' => $validated['due_date'],
            'status' => 'due',
            'notes' => $validated['notes'] ?? null,
            'created_by' => $request->user()->id,
        ]);

        return back()->with('success', 'Promotion due record created.');
    }

    public function completePromotion(Request $request, PersonnelPromotion $promotion): RedirectResponse
    {
        $personnelProfile = $promotion->personnelProfile;
        $this->authorizeHrmOfficerRecord($request, $personnelProfile);
        abort_unless($promotion->status === 'due', 422);

        DB::transaction(function () use ($promotion, $personnelProfile) {
            $promotion->update([
                'status' => 'promoted',
                'effective_date' => now()->toDateString(),
            ]);
            $personnelProfile->update([
                'rank' => $promotion->to_rank,
                'rank_level' => $promotion->to_rank_level,
                'promotion_date' => now()->toDateString(),
                'next_promotion_due_date' => now()->addYears(3)->toDateString(),
            ]);
        });

        return back()->with('success', 'Promotion completed.');
    }

    public function cancelPromotion(Request $request, PersonnelPromotion $promotion): RedirectResponse
    {
        $this->authorizeHrmOfficerRecord($request, $promotion->personnelProfile);
        abort_unless($promotion->status === 'due', 422);
        $promotion->update(['status' => 'cancelled']);

        return back()->with('success', 'Promotion record cancelled.');
    }

    public function storePosting(Request $request, PersonnelProfile $personnelProfile): RedirectResponse
    {
        $this->authorizeHrmOfficerRecord($request, $personnelProfile);
        $validated = $request->validate([
            'movement_type' => ['required', 'string', 'in:posting,transfer'],
            'to_police_station_id' => ['required', 'integer', 'exists:police_stations,id'],
            'to_police_post_id' => ['nullable', 'integer', 'exists:police_posts,id'],
            'effective_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $toPost = isset($validated['to_police_post_id'])
            ? PolicePost::findOrFail($validated['to_police_post_id'])
            : null;
        abort_if($toPost && $toPost->police_station_id !== (int) $validated['to_police_station_id'], 422, 'The selected post does not belong to the selected station.');

        PersonnelPosting::create([
            'personnel_profile_id' => $personnelProfile->id,
            'movement_type' => $validated['movement_type'],
            'from_police_station_id' => $personnelProfile->police_station_id,
            'from_police_post_id' => $personnelProfile->police_post_id,
            'to_police_station_id' => $validated['to_police_station_id'],
            'to_police_post_id' => $validated['to_police_post_id'] ?? null,
            'effective_date' => $validated['effective_date'],
            'status' => 'pending',
            'notes' => $validated['notes'] ?? null,
            'created_by' => $request->user()->id,
        ]);

        return back()->with('success', 'Posting or transfer recorded.');
    }

    public function completePosting(Request $request, PersonnelPosting $posting): RedirectResponse
    {
        $this->authorizeHrmOfficerRecord($request, $posting->personnelProfile);
        abort_unless($posting->status === 'pending', 422);

        DB::transaction(function () use ($posting) {
            $posting->update(['status' => 'completed']);
            $posting->personnelProfile->update([
                'police_station_id' => $posting->to_police_station_id,
                'police_post_id' => $posting->to_police_post_id,
            ]);
        });

        return back()->with('success', 'Posting or transfer completed.');
    }

    public function cancelPosting(Request $request, PersonnelPosting $posting): RedirectResponse
    {
        $this->authorizeHrmOfficerRecord($request, $posting->personnelProfile);
        abort_unless($posting->status === 'pending', 422);
        $posting->update(['status' => 'cancelled']);

        return back()->with('success', 'Posting or transfer cancelled.');
    }

    public function edit(PersonnelProfile $personnelProfile): View
    {
        $this->authorizeHrmOfficerRecord(request(), $personnelProfile);
        $personnelProfile->load('user');
        $departmentId = $this->hrmOfficerDepartmentId(request());

        return view('admin.hrm.edit', [
            'personnelProfile' => $personnelProfile,
            'users' => User::orderBy('name')->get(),
            'departments' => Department::where('status', 'active')
                ->when($departmentId, fn ($query) => $query->whereKey($departmentId))
                ->orderBy('name')
                ->get(),
            'ranks' => config('hrm.ranks'),
        ]);
    }

    public function update(Request $request, PersonnelProfile $personnelProfile): RedirectResponse
    {
        $this->authorizeHrmOfficerRecord($request, $personnelProfile);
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
            'promotion_date' => ['nullable', 'date'],
            'regiment' => ['nullable', 'string', 'max:255'],
            'department_id' => ['nullable', 'integer', 'exists:departments,id'],
            'employment_status' => ['required', 'string', 'in:active,inactive,on_leave,suspended'],
            'profile_picture' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $rank = collect(config('hrm.ranks'))->firstWhere('name', $validated['rank']);
        if ($departmentId = $this->hrmOfficerDepartmentId($request)) {
            $validated['department_id'] = $departmentId;
        }
        $validated['next_promotion_due_date'] = ! empty($validated['promotion_date'])
            ? Carbon::parse($validated['promotion_date'])->addYears(3)->toDateString()
            : null;
        unset($validated['profile_picture']);
        $profilePicture = $request->file('profile_picture');
        if ($profilePicture) {
            if ($personnelProfile->profile_picture) {
                Storage::disk('public')->delete($personnelProfile->profile_picture);
            }
            $validated['profile_picture'] = $profilePicture->store("hrm/personnel/{$personnelProfile->id}/profile", 'public');
        }
        $personnelProfile->update([
            ...$validated,
            'rank_level' => $rank['level'],
        ]);

        return redirect()->route('admin.hrm.show', $personnelProfile)->with('success', 'Personnel profile updated successfully.');
    }

    public function updateProfilePicture(Request $request, PersonnelProfile $personnelProfile): RedirectResponse
    {
        abort_unless(
            $request->user()->id === $personnelProfile->user_id
            || $request->user()->hasPermission('hrm.update'),
            403,
        );
        $request->validate([
            'profile_picture' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);
        $profilePicture = $request->file('profile_picture');
        abort_unless($profilePicture, 422, 'Choose a picture or snap one with your camera.');

        if ($personnelProfile->profile_picture) {
            Storage::disk('public')->delete($personnelProfile->profile_picture);
        }
        $personnelProfile->update([
            'profile_picture' => $profilePicture->store("hrm/personnel/{$personnelProfile->id}/profile", 'public'),
        ]);

        return back()->with('success', 'Profile picture updated successfully.');
    }

    public function destroy(PersonnelProfile $personnelProfile): RedirectResponse
    {
        $this->authorizeHrmOfficerRecord(request(), $personnelProfile);
        if ($personnelProfile->profile_picture) {
            Storage::disk('public')->delete($personnelProfile->profile_picture);
        }
        foreach ($personnelProfile->documents as $document) {
            Storage::disk($document->disk)->delete($document->path);
        }

        $personnelProfile->delete();

        return redirect()->route('admin.hrm.index')->with('success', 'Personnel record deleted successfully.');
    }

    public function storeDocument(Request $request, PersonnelProfile $personnelProfile): RedirectResponse
    {
        $this->authorizeHrmOfficerRecord($request, $personnelProfile);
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
        $this->authorizeHrmOfficerRecord(request(), $personnelProfile);
        abort_unless($document->personnel_profile_id === $personnelProfile->id, 404);

        return Storage::disk($document->disk)->download(
            $document->path,
            $document->original_name,
            ['Content-Type' => $document->mime_type ?: 'application/octet-stream'],
        );
    }

    public function destroyDocument(PersonnelProfile $personnelProfile, PersonnelDocument $document): RedirectResponse
    {
        $this->authorizeHrmOfficerRecord(request(), $personnelProfile);
        abort_unless($document->personnel_profile_id === $personnelProfile->id, 404);

        Storage::disk($document->disk)->delete($document->path);
        $document->delete();

        return redirect()->route('admin.hrm.show', $personnelProfile)->with('success', 'Officer document removed.');
    }

    private function hrmOfficerDepartmentId(Request $request): ?int
    {
        if (! $request->user()?->hasRole('hrm_officer')) {
            return null;
        }

        $departmentId = $request->user()->personnelProfile?->department_id;

        if ($departmentId) {
            return (int) $departmentId;
        }

        return Department::where('code', 'HRM')->value('id');
    }

    private function authorizeHrmOfficerRecord(Request $request, PersonnelProfile $personnelProfile): void
    {
        $departmentId = $this->hrmOfficerDepartmentId($request);

        if ($departmentId && $personnelProfile->department_id !== $departmentId) {
            abort(404);
        }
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
