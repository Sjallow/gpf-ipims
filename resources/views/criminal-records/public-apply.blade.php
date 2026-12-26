<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Certificate of Character Application | GPF</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100">
<main class="mx-auto max-w-3xl p-4 py-10">
    <div class="rounded-xl bg-white p-6 shadow-sm md:p-8">
        <h1 class="text-2xl font-bold text-[#10243A]">Certificate of Character Application</h1>
        <p class="mt-2 text-sm text-slate-500">Gambia Police Force — Criminal Records Office</p>

        @if(session('application_reference'))
            <div class="mt-5 rounded-lg border border-green-200 bg-green-50 p-4 text-green-700">
                Application submitted. Reference: <strong>{{ session('application_reference') }}</strong>
            </div>
        @endif

        <form method="POST" action="{{ route('criminal-records.public.apply.store') }}" class="mt-6 grid gap-5 md:grid-cols-2">
            @csrf
            <div class="md:col-span-2">
                <label class="mb-1 block text-sm font-semibold">Full Name *</label>
                <input name="full_name" value="{{ old('full_name') }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
            </div>
            <div>
                <label class="mb-1 block text-sm font-semibold">Date of Birth *</label>
                <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
            </div>
            <div>
                <label class="mb-1 block text-sm font-semibold">Place of Birth</label>
                <input name="place_of_birth" value="{{ old('place_of_birth') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2">
            </div>
            <div>
                <label class="mb-1 block text-sm font-semibold">Nationality *</label>
                <input name="nationality" value="{{ old('nationality') }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
            </div>
            <div>
                <label class="mb-1 block text-sm font-semibold">National ID / Passport</label>
                <input name="national_id" value="{{ old('national_id') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2">
            </div>
            <div>
                <label class="mb-1 block text-sm font-semibold">Phone *</label>
                <input name="phone" value="{{ old('phone') }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
            </div>
            <div>
                <label class="mb-1 block text-sm font-semibold">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2">
            </div>
            <div class="md:col-span-2">
                <label class="mb-1 block text-sm font-semibold">Address *</label>
                <textarea name="address" required rows="3" class="w-full rounded-lg border border-slate-300 px-3 py-2">{{ old('address') }}</textarea>
            </div>
            <div class="md:col-span-2">
                <label class="mb-1 block text-sm font-semibold">Purpose *</label>
                <input name="purpose" value="{{ old('purpose') }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
            </div>
            <div class="md:col-span-2">
                <label class="mb-1 block text-sm font-semibold">Additional Notes</label>
                <textarea name="notes" rows="3" class="w-full rounded-lg border border-slate-300 px-3 py-2">{{ old('notes') }}</textarea>
            </div>
            <div class="md:col-span-2 flex justify-end">
                <button class="rounded-lg bg-[#10243A] px-6 py-3 text-sm font-semibold text-white">Submit Application</button>
            </div>
        </form>
        @if($errors->any())
            <div class="mt-4 rounded-lg bg-red-50 p-3 text-sm text-red-700">{{ $errors->first() }}</div>
        @endif
    </div>
</main>
</body>
</html>
