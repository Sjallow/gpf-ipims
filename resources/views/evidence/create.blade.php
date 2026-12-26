@extends('layouts.app')

@section('title', 'Register Evidence')
@section('breadcrumb', 'Evidence Management / Register')
@section('page-title', 'Register Evidence or Exhibit')
@section('page-description', 'Connect the item to an existing case.')

@section('content')
<div class="max-w-4xl rounded-xl border border-slate-200 bg-white p-6">
    <form method="POST" action="{{ route('evidence.store') }}" enctype="multipart/form-data" class="grid gap-5 md:grid-cols-2">
        @csrf
        <div class="md:col-span-2">
            <label class="mb-1 block text-sm font-semibold">Connected Case *</label>
            <select name="case_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
                <option value="">Select a case</option>
                @foreach($cases as $case)
                    <option value="{{ $case->id }}" @selected((string) old('case_id') === (string) $case->id)>
                        {{ $case->case_number }} - {{ $case->title }}
                    </option>
                @endforeach
            </select>
            @error('case_id')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
        </div>

        @foreach([
            ['exhibit_number','Exhibit Number','text'],
            ['name','Evidence/Exhibit Name','text'],
            ['evidence_type','Evidence Type','text'],
            ['collected_by','Collected By','text'],
            ['collection_location','Collection Location','text'],
            ['condition','Condition','text'],
            ['storage_location','Storage Location','text'],
        ] as [$field, $label, $type])
            <div>
                <label class="mb-1 block text-sm font-semibold">{{ $label }} {{ in_array($field, ['exhibit_number','name','evidence_type']) ? '*' : '' }}</label>
                <input type="{{ $type }}" name="{{ $field }}" value="{{ old($field) }}"
                       @if(in_array($field, ['exhibit_number','name','evidence_type'])) required @endif
                       class="w-full rounded-lg border border-slate-300 px-3 py-2">
                @error($field)<p class="text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
        @endforeach

        <div>
            <label class="mb-1 block text-sm font-semibold">Collected At</label>
            <input type="datetime-local" name="collected_at" value="{{ old('collected_at') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2">
        </div>
        <div>
            <label class="mb-1 block text-sm font-semibold">Status *</label>
            <select name="status" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
                @foreach(['registered','in-storage','submitted-for-analysis','returned','disposed'] as $status)
                    <option value="{{ $status }}" @selected(old('status', 'registered') === $status)>{{ ucfirst(str_replace('-', ' ', $status)) }}</option>
                @endforeach
            </select>
        </div>

        <div class="md:col-span-2">
            <label class="mb-1 block text-sm font-semibold">Description</label>
            <textarea name="description" rows="4" class="w-full rounded-lg border border-slate-300 px-3 py-2">{{ old('description') }}</textarea>
        </div>
        <div class="md:col-span-2">
            <label class="mb-1 block text-sm font-semibold">Attachments</label>
            <input type="file" name="attachments[]" multiple class="w-full rounded-lg border border-slate-300 px-3 py-2">
            <p class="mt-1 text-xs text-slate-500">Select one or more files (maximum 10 files).</p>
            @error('attachments')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
            @error('attachments.*')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
        </div>

        <div class="flex justify-end gap-3 md:col-span-2">
            <a href="{{ route('evidence.index') }}" class="rounded-lg border border-slate-300 px-5 py-3 text-sm font-semibold">Cancel</a>
            <button class="rounded-lg bg-[#10243A] px-5 py-3 text-sm font-semibold text-white">Register Evidence</button>
        </div>
    </form>
</div>
@endsection
