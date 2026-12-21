<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PolicePost;
use App\Models\PoliceStation;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PolicePostController extends Controller
{
    public function index()
    {
        $posts = PolicePost::with([
            'policeStation.division.region',
            'creator',
            'updater',
        ])->latest()->paginate(15);

        return view('admin.police-posts.index', compact('posts'));
    }

    public function create()
    {
        $stations = PoliceStation::with('division.region')
            ->where('status', 'active')
            ->whereHas('division', function ($query) {
                $query->where('status', 'active')
                    ->whereHas('region', function ($regionQuery) {
                        $regionQuery->where('status', 'active');
                    });
            })
            ->orderBy('name')
            ->get();

        return view('admin.police-posts.create', compact('stations'));
    }

    public function store(Request $request, AuditService $audit)
    {
        $validated = $request->validate([
            'police_station_id' => [
                'required',
                Rule::exists('police_stations', 'id')
                    ->where(fn ($query) => $query->where('status', 'active')),
            ],
            'name' => [
                'required',
                'string',
                'max:150',
                Rule::unique('police_posts', 'name')
                    ->where('police_station_id', $request->police_station_id),
            ],
            'code' => [
                'required',
                'string',
                'max:30',
                'alpha_dash',
                Rule::unique('police_posts', 'code')
                    ->where('police_station_id', $request->police_station_id),
            ],
            'address' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $validated['status'] = 'active';
        $validated['created_by'] = $request->user()->id;

        DB::transaction(function () use ($validated, $audit) {
            $post = PolicePost::create($validated);

            $audit->log(
                'created',
                'police_posts',
                $post,
                [],
                $post->getAttributes(),
                'Police post registration.'
            );
        });

        return redirect()
            ->route('admin.police-posts.index')
            ->with('success', 'Police post registered successfully.');
    }

    public function show(PolicePost $policePost)
    {
        $policePost->load([
            'policeStation.division.region',
            'creator',
            'updater',
        ]);

        return view('admin.police-posts.show', compact('policePost'));
    }

    public function edit(PolicePost $policePost)
    {
        $stations = PoliceStation::with('division.region')
            ->where('status', 'active')
            ->whereHas('division', function ($query) {
                $query->where('status', 'active')
                    ->whereHas('region', function ($regionQuery) {
                        $regionQuery->where('status', 'active');
                    });
            })
            ->orderBy('name')
            ->get();

        return view('admin.police-posts.edit', compact(
            'policePost',
            'stations'
        ));
    }

    public function update(
        Request $request,
        PolicePost $policePost,
        AuditService $audit
    ) {
        $validated = $request->validate([
            'police_station_id' => [
                'required',
                Rule::exists('police_stations', 'id')
                    ->where(fn ($query) => $query->where('status', 'active')),
            ],
            'name' => [
                'required',
                'string',
                'max:150',
                Rule::unique('police_posts', 'name')
                    ->where('police_station_id', $request->police_station_id)
                    ->ignore($policePost->id),
            ],
            'code' => [
                'required',
                'string',
                'max:30',
                'alpha_dash',
                Rule::unique('police_posts', 'code')
                    ->where('police_station_id', $request->police_station_id)
                    ->ignore($policePost->id),
            ],
            'address' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $oldValues = $policePost->getAttributes();
        $validated['updated_by'] = $request->user()->id;

        DB::transaction(function () use (
            $policePost,
            $validated,
            $oldValues,
            $audit
        ) {
            $policePost->update($validated);

            $audit->log(
                'updated',
                'police_posts',
                $policePost,
                $oldValues,
                $policePost->fresh()->getAttributes(),
                'Police post information updated.'
            );
        });

        return redirect()
            ->route('admin.police-posts.index')
            ->with('success', 'Police post updated successfully.');
    }

    public function toggleStatus(
        PolicePost $policePost,
        AuditService $audit
    ) {
        $oldValues = $policePost->getAttributes();

        $newStatus = $policePost->status === 'active'
            ? 'inactive'
            : 'active';

        DB::transaction(function () use (
            $policePost,
            $newStatus,
            $oldValues,
            $audit
        ) {
            $policePost->update([
                'status' => $newStatus,
                'updated_by' => auth()->id(),
            ]);

            $audit->log(
                'status_changed',
                'police_posts',
                $policePost,
                $oldValues,
                $policePost->fresh()->getAttributes(),
                'Police post status changed.'
            );
        });

        return redirect()
            ->route('admin.police-posts.index')
            ->with('success', 'Police post status updated successfully.');
    }
public function destroy(
    Request $request,
    PolicePost $policePost,
    AuditService $audit
) {
    $validated = $request->validate([
        'reason' => ['required', 'string', 'min:10', 'max:1000'],
    ]);

    DB::transaction(function () use (
        $policePost,
        $validated,
        $audit
    ) {
        $post = PolicePost::whereKey($policePost->id)
            ->lockForUpdate()
            ->firstOrFail();

        $oldValues = $post->getAttributes();

        $audit->log(
            'deleted',
            'police_posts',
            $post,
            $oldValues,
            [],
            $validated['reason']
        );

        $post->delete();
    });

    return redirect()
        ->route('admin.police-posts.index')
        ->with('success', 'Police post deleted successfully.');
}
}
