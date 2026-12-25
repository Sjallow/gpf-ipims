@extends('layouts.app')

@section('title', 'Personnel Profile')
@section('page-title', $personnelProfile->user->name)
@section('page-description', 'Personnel and reporting information.')

@section('content')
    @if (session('success'))
        <div class="mb-5 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ session('success') }}</div>
    @endif

    <section class="theme-card max-w-3xl rounded-2xl p-6">
        <div class="mb-6 flex flex-wrap items-center gap-5 border-b border-slate-200 pb-6">
            @if ($personnelProfile->profile_picture)
                <img src="{{ Storage::disk('public')->url($personnelProfile->profile_picture) }}" alt="{{ $personnelProfile->name }} {{ $personnelProfile->surname }}" class="h-20 w-20 rounded-full object-cover">
            @else
                <div class="flex h-20 w-20 items-center justify-center rounded-full bg-slate-100 text-xl font-bold text-slate-500">{{ str($personnelProfile->name)->substr(0, 1) }}{{ str($personnelProfile->surname)->substr(0, 1) }}</div>
            @endif
            @if (auth()->id() === $personnelProfile->user_id || auth()->user()->hasPermission('hrm.update'))
                <form method="POST" action="{{ route('admin.hrm.profile-picture.update', $personnelProfile) }}" enctype="multipart/form-data" class="max-w-sm">
                    @csrf
                    <label class="mb-2 block text-sm font-semibold">Profile picture</label>
                    <input type="file" name="profile_picture" accept="image/jpeg,image/png,image/webp" class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <p class="mt-1 text-xs text-slate-500">Choose or snap a JPG, JPEG, PNG or WebP picture (maximum 5 MB).</p>
                    <button type="submit" class="mt-3 rounded-lg bg-[#10243A] px-4 py-2 text-sm font-semibold text-white">Update Picture</button>
                </form>
            @endif
        </div>
        <dl class="grid gap-4 sm:grid-cols-2">
            <div class="rounded-lg bg-slate-50 p-4"><dt class="text-xs text-slate-500">Name</dt><dd class="mt-1 font-semibold">{{ $personnelProfile->name }}</dd></div>
            <div class="rounded-lg bg-slate-50 p-4"><dt class="text-xs text-slate-500">Surname</dt><dd class="mt-1 font-semibold">{{ $personnelProfile->surname }}</dd></div>
            <div class="rounded-lg bg-slate-50 p-4"><dt class="text-xs text-slate-500">Age</dt><dd class="mt-1 font-semibold">{{ $personnelProfile->age }}</dd></div>
            <div class="rounded-lg bg-slate-50 p-4"><dt class="text-xs text-slate-500">Telephone</dt><dd class="mt-1 font-semibold">{{ $personnelProfile->telephone ?: 'Not provided' }}</dd></div>
            <div class="rounded-lg bg-slate-50 p-4 sm:col-span-2"><dt class="text-xs text-slate-500">Address</dt><dd class="mt-1 font-semibold">{{ $personnelProfile->address ?: 'Not provided' }}</dd></div>
            <div class="rounded-lg bg-slate-50 p-4"><dt class="text-xs text-slate-500">Date of enlistment</dt><dd class="mt-1 font-semibold">{{ $personnelProfile->date_of_enlistment?->format('d M Y') ?: 'Not provided' }}</dd></div>
            <div class="rounded-lg bg-slate-50 p-4"><dt class="text-xs text-slate-500">Service number</dt><dd class="mt-1 font-semibold">{{ $personnelProfile->service_number }}</dd></div>
            <div class="rounded-lg bg-slate-50 p-4"><dt class="text-xs text-slate-500">Rank</dt><dd class="mt-1 font-semibold">{{ $personnelProfile->rank }}</dd></div>
            <div class="rounded-lg bg-slate-50 p-4"><dt class="text-xs text-slate-500">Last promotion date</dt><dd class="mt-1 font-semibold">{{ $personnelProfile->promotion_date?->format('d M Y') ?: 'Not recorded' }}</dd></div>
            <div class="rounded-lg bg-slate-50 p-4"><dt class="text-xs text-slate-500">Next promotion due date</dt><dd class="mt-1 font-semibold {{ $personnelProfile->next_promotion_due_date && $personnelProfile->next_promotion_due_date->isPast() ? 'text-red-700' : '' }}">{{ $personnelProfile->next_promotion_due_date?->format('d M Y') ?: 'Not calculated' }}</dd></div>
            <div class="rounded-lg bg-slate-50 p-4"><dt class="text-xs text-slate-500">Regiment</dt><dd class="mt-1 font-semibold">{{ $personnelProfile->regiment ?: 'Not provided' }}</dd></div>
            <div class="rounded-lg bg-slate-50 p-4"><dt class="text-xs text-slate-500">Department</dt><dd class="mt-1 font-semibold">{{ $personnelProfile->department?->name ?? 'Unassigned' }}</dd></div>
            <div class="rounded-lg bg-slate-50 p-4"><dt class="text-xs text-slate-500">Current station</dt><dd class="mt-1 font-semibold">{{ $personnelProfile->policeStation?->name ?? 'Unassigned' }}</dd></div>
            <div class="rounded-lg bg-slate-50 p-4"><dt class="text-xs text-slate-500">Current post</dt><dd class="mt-1 font-semibold">{{ $personnelProfile->policePost?->name ?? 'Unassigned' }}</dd></div>
            <div class="rounded-lg bg-slate-50 p-4"><dt class="text-xs text-slate-500">Employment status</dt><dd class="mt-1 font-semibold">{{ str($personnelProfile->employment_status)->headline() }}</dd></div>
        </dl>

        @if (auth()->user()->hasPermission('hrm.update'))
            <div class="mt-6 grid gap-6 border-t border-slate-200 pt-6 lg:grid-cols-2">
                <form method="POST" action="{{ route('admin.hrm.promotions.store', $personnelProfile) }}" class="rounded-xl border border-slate-200 p-5">
                    @csrf
                    <h3 class="font-bold text-[#10243A]">Record promotion due</h3>
                    <div class="mt-4 space-y-4">
                        <div>
                            <label class="mb-2 block text-sm font-semibold">Promote to</label>
                            <select name="to_rank" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                                @foreach ($ranks as $rank)
                                    @if ($rank['level'] > $personnelProfile->rank_level)
                                        <option value="{{ $rank['name'] }}">{{ $rank['name'] }}</option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-semibold">Due date</label>
                            <input type="date" name="due_date" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-semibold">Notes</label>
                            <textarea name="notes" rows="2" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm"></textarea>
                        </div>
                    </div>
                    <button type="submit" class="mt-4 rounded-lg bg-amber-600 px-4 py-2.5 text-sm font-semibold text-white">Save Promotion Due</button>
                </form>

                <form method="POST" action="{{ route('admin.hrm.postings.store', $personnelProfile) }}" class="rounded-xl border border-slate-200 p-5">
                    @csrf
                    <h3 class="font-bold text-[#10243A]">Record posting or transfer</h3>
                    <div class="mt-4 space-y-4">
                        <div>
                            <label class="mb-2 block text-sm font-semibold">Movement type</label>
                            <select name="movement_type" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                                <option value="posting">Posting</option>
                                <option value="transfer">Transfer</option>
                            </select>
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-semibold">To station</label>
                            <select name="to_police_station_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                                @foreach ($stations as $station)
                                    <option value="{{ $station->id }}">{{ $station->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-semibold">To post (optional)</label>
                            <select name="to_police_post_id" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                                <option value="">No specific post</option>
                                @foreach ($posts as $post)
                                    <option value="{{ $post->id }}">{{ $post->name }} · {{ $post->policeStation?->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-semibold">Effective date</label>
                            <input type="date" name="effective_date" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-semibold">Notes</label>
                            <textarea name="notes" rows="2" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm"></textarea>
                        </div>
                    </div>
                    <button type="submit" class="mt-4 rounded-lg bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white">Save Movement</button>
                </form>
            </div>
        @endif

        <div class="mt-6 grid gap-6 border-t border-slate-200 pt-6 lg:grid-cols-2">
            <section>
                <h3 class="font-bold text-[#10243A]">Promotion history</h3>
                <div class="mt-3 divide-y divide-slate-100">
                    @forelse ($personnelProfile->promotions as $promotion)
                        <div class="py-3 text-sm">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div>
                                    <p class="font-semibold">{{ $promotion->from_rank }} → {{ $promotion->to_rank }}</p>
                                    <p class="text-xs text-slate-500">Due {{ $promotion->due_date->format('d M Y') }} · {{ str($promotion->status)->headline() }}</p>
                                </div>
                                @if ($promotion->status === 'due' && auth()->user()->hasPermission('hrm.update'))
                                    <div class="flex gap-2">
                                        <form method="POST" action="{{ route('admin.hrm.promotions.complete', $promotion) }}">@csrf @method('PATCH')<button class="text-xs font-semibold text-emerald-700">Complete</button></form>
                                        <form method="POST" action="{{ route('admin.hrm.promotions.cancel', $promotion) }}">@csrf @method('PATCH')<button class="text-xs font-semibold text-red-600">Cancel</button></form>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="mt-3 text-sm text-slate-500">No promotion records.</p>
                    @endforelse
                </div>
            </section>
            <section>
                <h3 class="font-bold text-[#10243A]">Posting / transfer history</h3>
                <div class="mt-3 divide-y divide-slate-100">
                    @forelse ($personnelProfile->postings as $posting)
                        <div class="py-3 text-sm">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div>
                                    <p class="font-semibold">{{ str($posting->movement_type)->headline() }} → {{ $posting->toStation?->name ?: 'Not assigned' }}{{ $posting->toPost ? ' · '.$posting->toPost->name : '' }}</p>
                                    <p class="text-xs text-slate-500">Effective {{ $posting->effective_date->format('d M Y') }} · {{ str($posting->status)->headline() }}</p>
                                </div>
                                @if ($posting->status === 'pending' && auth()->user()->hasPermission('hrm.update'))
                                    <div class="flex gap-2">
                                        <form method="POST" action="{{ route('admin.hrm.postings.complete', $posting) }}">@csrf @method('PATCH')<button class="text-xs font-semibold text-emerald-700">Complete</button></form>
                                        <form method="POST" action="{{ route('admin.hrm.postings.cancel', $posting) }}">@csrf @method('PATCH')<button class="text-xs font-semibold text-red-600">Cancel</button></form>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="mt-3 text-sm text-slate-500">No posting or transfer records.</p>
                    @endforelse
                </div>
            </section>
        </div>

        @if (auth()->user()->hasPermission('hrm.documents.upload'))
            <form method="POST" action="{{ route('admin.hrm.documents.store', $personnelProfile) }}" enctype="multipart/form-data" class="mt-6 border-t border-slate-200 pt-6">
                @csrf
                <h3 class="font-bold text-[#10243A]">Scan or upload officer document</h3>
                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-semibold">Document type</label>
                        <select name="document_type" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                            @foreach (['National ID', 'Passport', 'Service Record', 'Appointment Letter', 'Promotion Letter', 'Training Certificate', 'Medical Record', 'General', 'Other'] as $type)
                                <option>{{ $type }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-semibold">Document title</label>
                        <input name="document_title" required maxlength="255" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="mb-2 block text-sm font-semibold">Document file</label>
                        <input type="file" name="documents[]" required accept=".pdf,image/*" capture="environment" multiple class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <p class="mt-1 text-xs text-slate-500">Select or scan multiple PDF/JPG/JPEG/PNG/TIFF files. Maximum 50 MB per file.</p>
                    </div>
                </div>
                <button type="submit" class="mt-4 rounded-lg bg-[#10243A] px-4 py-2.5 text-sm font-semibold text-white">Save Documents</button>
            </form>
        @endif

        <div class="mt-6 border-t border-slate-200 pt-6">
            <h3 class="font-bold text-[#10243A]">Officer documents</h3>
            @if ($personnelProfile->documents->isNotEmpty())
                <div class="mt-3 divide-y divide-slate-100">
                    @foreach ($personnelProfile->documents as $document)
                        <div class="flex flex-wrap items-center justify-between gap-3 py-3">
                            <div>
                                <p class="text-sm font-semibold text-[#10243A]">{{ $document->title }}</p>
                                <p class="text-xs text-slate-500">{{ $document->document_type }} · {{ $document->original_name }} · {{ number_format($document->file_size / 1024, 1) }} KB</p>
                            </div>
                            <div class="flex gap-3">
                                <a href="{{ route('admin.hrm.documents.download', [$personnelProfile, $document]) }}" class="text-sm font-semibold text-blue-600">Download</a>
                                @if (auth()->user()->hasPermission('hrm.documents.delete'))
                                    <form method="POST" action="{{ route('admin.hrm.documents.destroy', [$personnelProfile, $document]) }}" onsubmit="return confirm('Remove this document?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-sm font-semibold text-red-600">Delete</button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="mt-3 text-sm text-slate-500">No officer documents uploaded.</p>
            @endif
        </div>

        <div class="mt-6 flex gap-3">
            @if (auth()->user()->hasPermission('hrm.update'))
                <a href="{{ route('admin.hrm.edit', $personnelProfile) }}" class="rounded-lg bg-amber-500 px-4 py-2.5 text-sm font-semibold text-white">Edit Record</a>
            @endif
            @if (auth()->user()->hasPermission('hrm.delete'))
                <form method="POST" action="{{ route('admin.hrm.destroy', $personnelProfile) }}" onsubmit="return confirm('Delete this personnel record?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="rounded-lg bg-red-600 px-4 py-2.5 text-sm font-semibold text-white">Delete Record</button>
                </form>
            @endif
            <a href="{{ route('admin.hrm.index') }}" class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold">Back to Personnel</a>
        </div>
    </section>
@endsection
