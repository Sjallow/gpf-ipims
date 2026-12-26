@extends('layouts.app')

@section('title', 'Traffic Management')

@section('content')
    <div class="space-y-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Traffic Management</h1>
            <p class="mt-1 text-sm text-slate-500">Traffic laws, fines, and road spot checks.</p>
        </div>

        @if (session('success'))
            <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        <section class="rounded-xl border border-slate-200 bg-white">
            <div class="border-b border-slate-200 px-6 py-4">
                <h2 class="text-lg font-semibold text-slate-900">Traffic laws</h2>
            </div>
            <div class="p-6">
                @if (auth()->user()->hasPermission('traffic.create'))
                    <form method="POST" action="{{ route('traffic.laws.store') }}" class="mb-6 grid gap-3 md:grid-cols-2">
                        @csrf
                        <input name="reference" required placeholder="Law reference" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <input name="title" required placeholder="Law title" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <textarea name="description" placeholder="Description" class="rounded-lg border border-slate-300 px-3 py-2 text-sm md:col-span-2"></textarea>
                        <input name="default_fine" type="number" min="0" step="0.01" placeholder="Default fine" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <label class="flex items-center gap-2 text-sm text-slate-700">
                            <input type="checkbox" name="is_active" value="1" checked> Active
                        </label>
                        <button class="rounded-lg bg-[#10243A] px-4 py-2 text-sm font-semibold text-white md:justify-self-start">Add law</button>
                    </form>
                @endif

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50 text-left text-xs uppercase text-slate-500">
                            <tr><th class="px-3 py-2">Reference</th><th class="px-3 py-2">Title</th><th class="px-3 py-2">Default fine</th><th class="px-3 py-2">Status</th><th></th></tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @forelse ($laws as $law)
                                <tr>
                                    <td class="px-3 py-3 font-medium">{{ $law->reference }}</td>
                                    <td class="px-3 py-3">
                                        {{ $law->title }}
                                        @if (auth()->user()->hasPermission('traffic.update'))
                                            @php($lawUpdateUrl = route('traffic.laws.update', $law))
                                            <details class="mt-2">
                                                <summary class="cursor-pointer text-xs font-semibold text-[#10243A]">Edit law</summary>
                                                <form method="POST" action="{{ $lawUpdateUrl }}" class="mt-2 grid gap-2 rounded border border-slate-200 p-3">
                                                    @csrf @method('PUT')
                                                    <input name="reference" required value="{{ $law->reference }}" class="rounded border border-slate-300 px-2 py-1 text-xs">
                                                    <input name="title" required value="{{ $law->title }}" class="rounded border border-slate-300 px-2 py-1 text-xs">
                                                    <textarea name="description" class="rounded border border-slate-300 px-2 py-1 text-xs">{{ $law->description }}</textarea>
                                                    <input name="default_fine" type="number" min="0" step="0.01" value="{{ $law->default_fine }}" class="rounded border border-slate-300 px-2 py-1 text-xs">
                                                    <label class="flex items-center gap-2 text-xs"><input type="checkbox" name="is_active" value="1" @checked($law->is_active)> Active</label>
                                                    <button class="rounded bg-[#10243A] px-3 py-1 text-xs font-semibold text-white">Save</button>
                                                </form>
                                            </details>
                                        @endif
                                    </td>
                                    <td class="px-3 py-3">{{ $law->default_fine === null ? '—' : number_format((float) $law->default_fine, 2) }}</td>
                                    <td class="px-3 py-3">{{ $law->is_active ? 'Active' : 'Inactive' }}</td>
                                    <td class="px-3 py-3">
                                        @if (auth()->user()->hasPermission('traffic.delete'))
                                            @php($lawDestroyUrl = route('traffic.laws.destroy', $law))
                                            <form method="POST" action="{{ $lawDestroyUrl }}" onsubmit="return confirm('Delete this traffic law?')">
                                                @csrf @method('DELETE')
                                                <button class="text-red-600">Delete</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-3 py-6 text-center text-slate-500">No traffic laws recorded.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <section class="rounded-xl border border-slate-200 bg-white">
            <div class="border-b border-slate-200 px-6 py-4">
                <h2 class="text-lg font-semibold text-slate-900">Traffic fines</h2>
            </div>
            <div class="p-6">
                @if (auth()->user()->hasPermission('traffic.create'))
                    <form method="POST" action="{{ route('traffic.fines.store') }}" class="mb-6 grid gap-3 md:grid-cols-3">
                        @csrf
                        <input name="reference" required placeholder="Fine reference" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <select name="traffic_law_id" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            <option value="">Select traffic law</option>
                            @foreach ($laws as $law)
                                <option value="{{ $law->id }}">{{ $law->reference }} — {{ $law->title }}</option>
                            @endforeach
                        </select>
                        <input name="offender_name" required placeholder="Offender name" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <input name="driving_license_number" placeholder="Licence number" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <input name="vehicle_registration" required placeholder="Vehicle registration" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <input name="offence" required placeholder="Offence" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <input name="location" required placeholder="Location" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <input name="amount" required type="number" min="0" step="0.01" placeholder="Amount" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <input name="issued_at" required type="datetime-local" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <select name="status" required class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            <option value="unpaid">Unpaid</option>
                            <option value="paid">Paid</option>
                            <option value="waived">Waived</option>
                        </select>
                        <textarea name="notes" placeholder="Notes" class="rounded-lg border border-slate-300 px-3 py-2 text-sm md:col-span-3"></textarea>
                        <button class="rounded-lg bg-[#10243A] px-4 py-2 text-sm font-semibold text-white md:justify-self-start">Record fine</button>
                    </form>
                @endif

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50 text-left text-xs uppercase text-slate-500">
                            <tr><th class="px-3 py-2">Reference</th><th class="px-3 py-2">Offender / vehicle</th><th class="px-3 py-2">Offence</th><th class="px-3 py-2">Amount</th><th class="px-3 py-2">Status</th><th></th></tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @forelse ($fines as $fine)
                                <tr>
                                    <td class="px-3 py-3 font-medium">{{ $fine->reference }}</td>
                                    <td class="px-3 py-3">{{ $fine->offender_name }}<br><span class="text-xs text-slate-500">{{ $fine->vehicle_registration }}</span></td>
                                    <td class="px-3 py-3">{{ $fine->law?->reference ? $fine->law->reference.' — ' : '' }}{{ $fine->offence }}</td>
                                    <td class="px-3 py-3">{{ number_format((float) $fine->amount, 2) }}</td>
                                    <td class="px-3 py-3">
                                        @if (auth()->user()->hasPermission('traffic.update'))
                                            @php($fineStatusUrl = route('traffic.fines.status', $fine))
                                            <form method="POST" action="{{ $fineStatusUrl }}">
                                                @csrf @method('PATCH')
                                                <select name="status" onchange="this.form.submit()" class="rounded border border-slate-300 px-2 py-1 text-xs">
                                                    @foreach (['unpaid', 'paid', 'waived'] as $status)
                                                        <option value="{{ $status }}" @selected($fine->status === $status)>{{ ucfirst($status) }}</option>
                                                    @endforeach
                                                </select>
                                            </form>
                                        @else
                                            {{ ucfirst($fine->status) }}
                                        @endif
                                    </td>
                                    <td class="px-3 py-3">
                                        @if (auth()->user()->hasPermission('traffic.delete'))
                                            @php($fineDestroyUrl = route('traffic.fines.destroy', $fine))
                                            <form method="POST" action="{{ $fineDestroyUrl }}" onsubmit="return confirm('Delete this fine?')">
                                                @csrf @method('DELETE')
                                                <button class="text-red-600">Delete</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="px-3 py-6 text-center text-slate-500">No traffic fines recorded.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <section class="rounded-xl border border-slate-200 bg-white">
            <div class="border-b border-slate-200 px-6 py-4">
                <h2 class="text-lg font-semibold text-slate-900">Spot checks</h2>
            </div>
            <div class="p-6">
                @if (auth()->user()->hasPermission('traffic.create'))
                    <form method="POST" action="{{ route('traffic.spot-checks.store') }}" class="mb-6 grid gap-3 md:grid-cols-3">
                        @csrf
                        <input name="reference" required placeholder="Check reference" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <input name="location" required placeholder="Location" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <input name="checked_at" required type="datetime-local" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <input name="vehicle_registration" placeholder="Vehicle registration" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <input name="driver_name" placeholder="Driver name" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <input name="driving_license_number" placeholder="Licence number" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <input name="outcome" required placeholder="Outcome" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <textarea name="observations" placeholder="Observations" class="rounded-lg border border-slate-300 px-3 py-2 text-sm md:col-span-2"></textarea>
                        <button class="rounded-lg bg-[#10243A] px-4 py-2 text-sm font-semibold text-white md:justify-self-start">Record spot check</button>
                    </form>
                @endif

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50 text-left text-xs uppercase text-slate-500">
                            <tr><th class="px-3 py-2">Reference</th><th class="px-3 py-2">Location / date</th><th class="px-3 py-2">Vehicle / driver</th><th class="px-3 py-2">Outcome</th><th></th></tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @forelse ($spotChecks as $spotCheck)
                                <tr>
                                    <td class="px-3 py-3 font-medium">{{ $spotCheck->reference }}</td>
                                    <td class="px-3 py-3">{{ $spotCheck->location }}<br><span class="text-xs text-slate-500">{{ $spotCheck->checked_at->format('d M Y H:i') }}</span></td>
                                    <td class="px-3 py-3">{{ $spotCheck->vehicle_registration ?: '—' }}<br><span class="text-xs text-slate-500">{{ $spotCheck->driver_name ?: '—' }}</span></td>
                                    <td class="px-3 py-3">{{ $spotCheck->outcome }}</td>
                                    <td class="px-3 py-3">
                                        @if (auth()->user()->hasPermission('traffic.delete'))
                                            @php($spotCheckDestroyUrl = route('traffic.spot-checks.destroy', $spotCheck))
                                            <form method="POST" action="{{ $spotCheckDestroyUrl }}" onsubmit="return confirm('Delete this spot check?')">
                                                @csrf @method('DELETE')
                                                <button class="text-red-600">Delete</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-3 py-6 text-center text-slate-500">No spot checks recorded.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>
@endsection
