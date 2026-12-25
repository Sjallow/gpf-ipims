@extends('layouts.app')

@section('title', 'Personnel Profile')
@section('page-title', $personnelProfile->user->name)
@section('page-description', 'Personnel and reporting information.')

@section('content')
    @if (session('success'))
        <div class="mb-5 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ session('success') }}</div>
    @endif

    <section class="theme-card max-w-3xl rounded-2xl p-6">
        <dl class="grid gap-4 sm:grid-cols-2">
            <div class="rounded-lg bg-slate-50 p-4"><dt class="text-xs text-slate-500">Name</dt><dd class="mt-1 font-semibold">{{ $personnelProfile->name }}</dd></div>
            <div class="rounded-lg bg-slate-50 p-4"><dt class="text-xs text-slate-500">Surname</dt><dd class="mt-1 font-semibold">{{ $personnelProfile->surname }}</dd></div>
            <div class="rounded-lg bg-slate-50 p-4"><dt class="text-xs text-slate-500">Age</dt><dd class="mt-1 font-semibold">{{ $personnelProfile->age }}</dd></div>
            <div class="rounded-lg bg-slate-50 p-4"><dt class="text-xs text-slate-500">Telephone</dt><dd class="mt-1 font-semibold">{{ $personnelProfile->telephone ?: 'Not provided' }}</dd></div>
            <div class="rounded-lg bg-slate-50 p-4 sm:col-span-2"><dt class="text-xs text-slate-500">Address</dt><dd class="mt-1 font-semibold">{{ $personnelProfile->address ?: 'Not provided' }}</dd></div>
            <div class="rounded-lg bg-slate-50 p-4"><dt class="text-xs text-slate-500">Date of enlistment</dt><dd class="mt-1 font-semibold">{{ $personnelProfile->date_of_enlistment?->format('d M Y') ?: 'Not provided' }}</dd></div>
            <div class="rounded-lg bg-slate-50 p-4"><dt class="text-xs text-slate-500">Service number</dt><dd class="mt-1 font-semibold">{{ $personnelProfile->service_number }}</dd></div>
            <div class="rounded-lg bg-slate-50 p-4"><dt class="text-xs text-slate-500">Rank</dt><dd class="mt-1 font-semibold">{{ $personnelProfile->rank }}</dd></div>
            <div class="rounded-lg bg-slate-50 p-4"><dt class="text-xs text-slate-500">Regiment</dt><dd class="mt-1 font-semibold">{{ $personnelProfile->regiment ?: 'Not provided' }}</dd></div>
            <div class="rounded-lg bg-slate-50 p-4"><dt class="text-xs text-slate-500">Department</dt><dd class="mt-1 font-semibold">{{ $personnelProfile->department?->name ?? 'Unassigned' }}</dd></div>
            <div class="rounded-lg bg-slate-50 p-4"><dt class="text-xs text-slate-500">Employment status</dt><dd class="mt-1 font-semibold">{{ str($personnelProfile->employment_status)->headline() }}</dd></div>
        </dl>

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
