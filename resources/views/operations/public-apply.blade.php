<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Permit Application | GPF-IPIMS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-900">
    <main class="mx-auto max-w-5xl px-4 py-10">
        <div class="mb-8 rounded-2xl bg-[#10243A] p-6 text-white">
            <p class="text-sm font-semibold uppercase tracking-widest text-[#C49A45]">Gambia Police Force</p>
            <h1 class="mt-2 text-3xl font-bold">Event Permit Application</h1>
            <p class="mt-2 max-w-2xl text-sm text-slate-300">Submit event details for review by the Commissioner of Operations and AIG Operations.</p>
        </div>

        @if (session('success'))
            <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 p-5 text-emerald-900">
                <p class="font-semibold">{{ session('success') }}</p>
                @if (session('permit_reference'))
                    <p class="mt-1">Your application reference is <strong>{{ session('permit_reference') }}</strong>. Keep this reference for enquiries.</p>
                @endif
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
                <p class="font-semibold">Please correct the highlighted information.</p>
                <ul class="mt-2 list-disc pl-5">
                    @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('operations.public.apply.store') }}" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            @csrf
            <h2 class="text-xl font-bold text-[#10243A]">Applicant and event details</h2>
            <div class="mt-5 grid gap-5 md:grid-cols-2">
                <label class="text-sm font-semibold">Applicant name *<input name="applicant_name" value="{{ old('applicant_name') }}" required class="mt-2 w-full rounded-lg border border-slate-300 px-3 py-2"></label>
                <label class="text-sm font-semibold md:col-span-2">Applicant address *<textarea name="applicant_address" required rows="3" class="mt-2 w-full rounded-lg border border-slate-300 px-3 py-2">{{ old('applicant_address') }}</textarea></label>
                <label class="text-sm font-semibold">Organisation<input name="organization" value="{{ old('organization') }}" class="mt-2 w-full rounded-lg border border-slate-300 px-3 py-2"></label>
                <label class="text-sm font-semibold">Telephone *<input name="telephone" value="{{ old('telephone') }}" required class="mt-2 w-full rounded-lg border border-slate-300 px-3 py-2"></label>
                <label class="text-sm font-semibold">Email<input type="email" name="email" value="{{ old('email') }}" class="mt-2 w-full rounded-lg border border-slate-300 px-3 py-2"></label>
                <label class="text-sm font-semibold">Event name *<input name="event_name" value="{{ old('event_name') }}" required class="mt-2 w-full rounded-lg border border-slate-300 px-3 py-2"></label>
                <label class="text-sm font-semibold">Event type *
                    <input name="event_type" value="{{ old('event_type') }}" required list="event-types" placeholder="Select or enter an event type" class="mt-2 w-full rounded-lg border border-slate-300 px-3 py-2">
                    <datalist id="event-types">
                        <option value="Concert"></option>
                        <option value="Funeral"></option>
                        <option value="Procession"></option>
                        <option value="Conference"></option>
                        <option value="Community event"></option>
                        <option value="Demolitions"></option>
                        <option value="Eviction"></option>
                        <option value="Demonstrations"></option>
                        <option value="Protest"></option>
                    </datalist>
                </label>
                <label class="text-sm font-semibold">Start date and time *<input type="datetime-local" name="starts_at" value="{{ old('starts_at') }}" required class="mt-2 w-full rounded-lg border border-slate-300 px-3 py-2"></label>
                <label class="text-sm font-semibold">End date and time *<input type="datetime-local" name="ends_at" value="{{ old('ends_at') }}" required class="mt-2 w-full rounded-lg border border-slate-300 px-3 py-2"></label>
                <label class="text-sm font-semibold">Venue *<input name="venue" value="{{ old('venue') }}" required class="mt-2 w-full rounded-lg border border-slate-300 px-3 py-2"></label>
                <label class="text-sm font-semibold">Expected attendees<input type="number" min="1" name="expected_attendees" value="{{ old('expected_attendees') }}" class="mt-2 w-full rounded-lg border border-slate-300 px-3 py-2"></label>
            </div>
            <label class="mt-5 block text-sm font-semibold">Event address / route *<textarea name="address" required rows="3" class="mt-2 w-full rounded-lg border border-slate-300 px-3 py-2">{{ old('address') }}</textarea></label>
            <label class="mt-5 block text-sm font-semibold">Event description *<textarea name="event_description" required rows="4" class="mt-2 w-full rounded-lg border border-slate-300 px-3 py-2">{{ old('event_description') }}</textarea></label>
            <label class="mt-5 block text-sm font-semibold">Public safety plan<textarea name="public_safety_plan" rows="4" class="mt-2 w-full rounded-lg border border-slate-300 px-3 py-2">{{ old('public_safety_plan') }}</textarea></label>
            <label class="mt-5 block text-sm font-semibold">Special requirements<textarea name="special_requirements" rows="3" class="mt-2 w-full rounded-lg border border-slate-300 px-3 py-2">{{ old('special_requirements') }}</textarea></label>
            <label class="mt-5 flex items-start gap-3 rounded-lg border border-slate-200 p-4">
                <input type="checkbox" name="piu_deployment_requested" value="1" @checked(old('piu_deployment_requested')) class="mt-1">
                <span><strong>Deployment Support</strong><br><small>Deployment is subject to operational assessment and availability.</small></span>
            </label>
            <label class="mt-5 block text-sm font-semibold">Deployment unit *
                <select name="deployment_support_unit" id="deployment_support_unit" class="mt-2 w-full rounded-lg border border-slate-300 px-3 py-2">
                    <option value="">Select a unit</option>
                    @foreach (['PIU', 'GD', 'Traffic'] as $unit)
                        <option value="{{ $unit }}" @selected(old('deployment_support_unit') === $unit)>{{ $unit }}</option>
                    @endforeach
                </select>
            </label>
            <label class="mt-5 block text-sm font-semibold">Deployment Support details<textarea name="piu_deployment_notes" rows="3" class="mt-2 w-full rounded-lg border border-slate-300 px-3 py-2">{{ old('piu_deployment_notes') }}</textarea></label>
            <button class="mt-6 rounded-lg bg-[#C49A45] px-5 py-3 font-bold text-[#10243A]">Submit permit application</button>
        </form>
    </main>
    <script>
        const deploymentRequested = document.querySelector('[name="piu_deployment_requested"]');
        const deploymentUnit = document.getElementById('deployment_support_unit');

        const syncDeploymentUnit = () => {
            deploymentUnit.disabled = !deploymentRequested.checked;
            if (!deploymentRequested.checked) {
                deploymentUnit.value = '';
            }
        };

        deploymentRequested.addEventListener('change', syncDeploymentUnit);
        syncDeploymentUnit();
    </script>
</body>
</html>
