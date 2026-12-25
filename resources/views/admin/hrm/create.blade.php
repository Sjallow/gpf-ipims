@extends('layouts.app')

@section('title', 'Add Personnel')
@section('page-title', 'Add Personnel Profile')
@section('page-description', 'Register personnel, rank, regiment and departmental information.')

@section('content')
    <form method="POST" action="{{ route('admin.hrm.store') }}" enctype="multipart/form-data" class="theme-card max-w-3xl rounded-2xl p-6">
        @csrf
        <div class="grid gap-5 md:grid-cols-2">
            <div class="md:col-span-2">
                <label class="mb-2 block text-sm font-semibold">Profile picture</label>
                <input type="file" name="profile_picture" accept="image/jpeg,image/png,image/webp" class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <p class="mt-1 text-xs text-slate-500">Choose or snap a JPG, JPEG, PNG or WebP picture (maximum 5 MB).</p>
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold">System user</label>
                <select name="user_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                    <option value="">Select user</option>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}" @selected(old('user_id') == $user->id)>{{ $user->name }} ({{ $user->email }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold">Service number</label>
                <input name="service_number" value="{{ old('service_number') }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold">Name</label>
                <input name="name" value="{{ old('name') }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold">Surname</label>
                <input name="surname" value="{{ old('surname') }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold">Age</label>
                <input type="number" name="age" value="{{ old('age') }}" required min="18" max="100" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold">Telephone</label>
                <input name="telephone" value="{{ old('telephone') }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
            </div>
            <div class="md:col-span-2">
                <label class="mb-2 block text-sm font-semibold">Address</label>
                <textarea name="address" required rows="2" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">{{ old('address') }}</textarea>
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold">Date of enlistment</label>
                <input type="date" name="date_of_enlistment" value="{{ old('date_of_enlistment') }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold">Rank</label>
                <select name="rank" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                    @foreach ($ranks as $rank)
                        <option @selected(old('rank') === $rank['name'])>{{ $rank['name'] }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold">Last promotion date</label>
                <input type="date" name="promotion_date" value="{{ old('promotion_date') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                <p class="mt-1 text-xs text-slate-500">Next promotion due date is calculated three years later.</p>
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold">Regiment</label>
                <input name="regiment" value="{{ old('regiment') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold">Department</label>
                <select name="department_id" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                    <option value="">Unassigned</option>
                    @foreach ($departments as $department)
                        <option value="{{ $department->id }}" @selected(old('department_id') == $department->id)>{{ $department->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold">Employment status</label>
                <select name="employment_status" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                    @foreach (['active', 'inactive', 'on_leave', 'suspended'] as $status)
                        <option value="{{ $status }}" @selected(old('employment_status', 'active') === $status)>{{ str($status)->headline() }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="mt-6 border-t border-slate-200 pt-6">
            <h3 class="font-bold text-[#10243A]">Officer documents</h3>
            <p class="mt-1 text-sm text-slate-500">Scan using a camera/device or upload PDF or image documents.</p>
            <div class="mt-4 grid gap-5 md:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm font-semibold">Document type</label>
                    <select name="document_type" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                        <option value="">General / No document</option>
                        @foreach (['National ID', 'Passport', 'Service Record', 'Appointment Letter', 'Promotion Letter', 'Training Certificate', 'Medical Record', 'Other'] as $type)
                            <option @selected(old('document_type') === $type)>{{ $type }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-2 block text-sm font-semibold">Document title</label>
                    <input name="document_title" value="{{ old('document_title') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm" placeholder="e.g. 2026 appointment letter">
                </div>
                <div class="md:col-span-2">
                    <label class="mb-2 block text-sm font-semibold">Scan or upload document(s)</label>
                    <input type="file" name="documents[]" accept=".pdf,image/*" capture="environment" multiple class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <p class="mt-1 text-xs text-slate-500">PDF, JPG, JPEG, PNG or TIFF. Maximum 50 MB per file.</p>
                </div>
            </div>
        </div>

        @if ($errors->any())
            <div class="mt-5 rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="mt-6 flex gap-3">
            <button type="submit" class="rounded-lg bg-[#10243A] px-4 py-2.5 text-sm font-semibold text-white">Save Profile</button>
            <a href="{{ route('admin.hrm.index') }}" class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold">Cancel</a>
        </div>
    </form>
@endsection
