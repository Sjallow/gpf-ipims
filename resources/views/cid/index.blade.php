@extends('layouts.app')

@section('title', 'CID & Investigations')
@section('breadcrumb', 'Police Operations / CID & Investigations')
@section('page-title', 'CID Case Management')
@section('page-description', 'Register cases, record statements and manage the senior-officer and Commissioner review workflow.')

@section('content')
    <div class="mb-6 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">
        Training pilot: synthetic records only. Official operational rules are not approved.
    </div>

    @if (session('cid_action'))
        <div class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900">
            {{ session('cid_action') }}
        </div>
    @endif

    <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <h2 class="text-lg font-bold text-[#10243A]">Case workflow</h2>
                <p class="mt-1 text-sm text-slate-500">Cases move through statements, senior review and Commissioner recommendation.</p>
            </div>
            @if (auth()->user()->hasPermission('cases.create'))
                <button type="button" class="rounded-lg bg-[#10243A] px-4 py-2.5 text-sm font-semibold text-white">Register new case</button>
            @endif
        </div>

        <div class="mt-6 grid gap-3 md:grid-cols-5">
            @foreach ([
                ['1', 'Case registered'],
                ['2', 'Statements obtained'],
                ['3', 'Senior officer review'],
                ['4', 'Commissioner recommendation'],
                ['5', 'Final disposition'],
            ] as [$number, $label])
                <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
                    <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-[#10243A] text-xs font-bold text-white">{{ $number }}</span>
                    <p class="mt-3 text-sm font-semibold text-[#10243A]">{{ $label }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <div class="mt-6 grid gap-6 xl:grid-cols-[380px_minmax(0,1fr)]">
        @if (auth()->user()->hasPermission('cases.create'))
            <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-bold text-[#10243A]">Register case</h2>
                <form method="POST" action="{{ route('cid.cases.store') }}" class="mt-5 space-y-4">
                    @csrf
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Case title</label>
                        <input name="title" value="{{ old('title') }}" required type="text" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm" placeholder="Enter case title">
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Case category</label>
                        <select name="category" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                            @foreach (['Serious Crime', 'Theft', 'Assault', 'Property damage', 'Other / unclassified'] as $category)
                                <option @selected(old('category', 'Theft') === $category)>{{ $category }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Region</label>
                        <select name="region_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                            <option value="">Select region</option>
                            @foreach ($regions as $region)
                                <option value="{{ $region->id }}" @selected(old('region_id') == $region->id)>{{ $region->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Investigating officer</label>
                        <input name="investigating_officer" value="{{ old('investigating_officer') }}" required type="text" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm" placeholder="Officer name or ID">
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Initial summary</label>
                        <textarea name="summary" required rows="4" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">{{ old('summary') }}</textarea>
                    </div>
                    <button type="submit" class="w-full rounded-lg bg-[#10243A] px-4 py-3 text-sm font-semibold text-white">Register case</button>
                </form>
            </section>
        @endif

        <section class="min-w-0 rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 px-6 py-5">
                <h2 class="text-lg font-bold text-[#10243A]">Active cases</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[760px] text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-6 py-3 font-semibold">Case number</th>
                            <th class="px-6 py-3 font-semibold">Category</th>
                            <th class="px-6 py-3 font-semibold">Officer</th>
                            <th class="px-6 py-3 font-semibold">Review stage</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($cases as $policeCase)
                            <tr>
                                <td class="px-6 py-4 font-semibold text-[#10243A]">{{ $policeCase->case_number }}</td>
                                <td class="px-6 py-4">{{ $policeCase->category }}</td>
                                <td class="px-6 py-4">{{ $policeCase->investigating_officer }}</td>
                                <td class="px-6 py-4"><span class="rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700">{{ str($policeCase->status)->headline() }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-sm text-slate-500">No cases registered.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <section class="mt-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <h2 class="text-lg font-bold text-[#10243A]">Statements for GPF/SRK/2026/00089</h2>
                <p class="mt-1 text-sm text-slate-500">Record witness, voluntary and cautionary statements.</p>
            </div>
        </div>

        @if (auth()->user()->hasPermission('statements.view'))
            <div class="mt-5 grid gap-5 lg:grid-cols-3">
                @foreach ([
                    ['Witness statement', 'Statement obtained from a witness.', 'Witness name', 'statements.witness.create'],
                    ['Voluntary statement', 'Statement provided voluntarily.', 'Declarant name', 'statements.voluntary.create'],
                    ['Cautionary statement', 'Statement recorded after caution.', 'Declarant name', 'statements.cautionary.create'],
                ] as [$title, $description, $personLabel, $permission])
                    <div class="rounded-lg border border-slate-200 p-5">
                        <h3 class="font-bold text-[#10243A]">{{ $title }}</h3>
                        <p class="mt-1 text-xs text-slate-500">{{ $description }}</p>
                        @if (auth()->user()->hasPermission($permission))
                            <label class="mt-4 mb-2 block text-xs font-semibold text-slate-700">{{ $personLabel }}</label>
                            <input type="text" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            <label class="mt-4 mb-2 block text-xs font-semibold text-slate-700">Statement summary</label>
                            <textarea rows="4" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea>
                            <button type="button" class="mt-3 rounded-lg border border-[#10243A] px-3 py-2 text-sm font-semibold text-[#10243A]">Save statement</button>
                        @else
                            <p class="mt-4 rounded-lg bg-slate-50 px-3 py-3 text-xs text-slate-500">View only; statement entry is not assigned to this role.</p>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        @if (auth()->user()->hasPermission('cases.review'))
            <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-bold text-[#10243A]">Senior Officer review</h2>
                <p class="mt-1 text-sm text-slate-500">Review case file and statements before forwarding.</p>
                <label class="mt-5 mb-2 block text-sm font-semibold text-slate-700">Review decision</label>
                <select class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                    <option>Forward to Commissioner</option>
                    <option>Return for further investigation</option>
                </select>
                <label class="mt-4 mb-2 block text-sm font-semibold text-slate-700">Senior officer comments</label>
                <textarea rows="4" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm"></textarea>
                @if (auth()->user()->hasPermission('cases.forward'))
                    <button type="button" class="mt-3 rounded-lg bg-[#10243A] px-4 py-2.5 text-sm font-semibold text-white">Submit review and forward to Commissioner</button>
                @else
                    <button type="button" class="mt-3 rounded-lg bg-[#10243A] px-4 py-2.5 text-sm font-semibold text-white">Submit review</button>
                @endif
            </section>
        @endif

        @if (auth()->user()->hasPermission('cases.recommend'))
            <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-bold text-[#10243A]">Commissioner recommendation</h2>
                <p class="mt-1 text-sm text-slate-500">Provide the final recommendation for the reviewed case.</p>
                <label class="mt-5 mb-2 block text-sm font-semibold text-slate-700">Final recommendation</label>
                <select class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                    <option>Proceed</option>
                    <option>Further investigation</option>
                    <option>Close / no further action</option>
                </select>
                <label class="mt-4 mb-2 block text-sm font-semibold text-slate-700">Commissioner remarks</label>
                <textarea rows="4" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm"></textarea>
                <button type="button" class="mt-3 rounded-lg bg-[#10243A] px-4 py-2.5 text-sm font-semibold text-white">Issue recommendation</button>

                @if (auth()->user()->hasPermission('cases.return'))
                    <div class="mt-6 border-t border-slate-200 pt-5">
                        <h3 class="font-bold text-[#10243A]">Return case for further investigation</h3>
                        <p class="mt-1 text-sm text-slate-500">Use this if the Commissioner is not satisfied with the investigation.</p>
                        <form method="POST" action="{{ route('cid.cases.return', ['case' => 'GPF/SRK/2026/00089']) }}" class="mt-4 space-y-4">
                            @csrf
                            <div>
                                <label for="destination" class="mb-2 block text-sm font-semibold text-slate-700">Return to</label>
                                <select id="destination" name="destination" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                                    <option value="">Select destination</option>
                                    <option value="CID Officer">CID Officer for further investigation</option>
                                    <option value="CID Senior Officer">CID Senior Officer for review</option>
                                </select>
                            </div>
                            <div>
                                <label for="remarks" class="mb-2 block text-sm font-semibold text-slate-700">Reasons and required actions</label>
                                <textarea id="remarks" name="remarks" rows="4" required minlength="10" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm" placeholder="Explain why the investigation is unsatisfactory and what additional work is required."></textarea>
                            </div>
                            @error('remarks')
                                <p class="text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            <button type="submit" class="rounded-lg bg-red-700 px-4 py-2.5 text-sm font-semibold text-white">Send file back</button>
                        </form>
                    </div>
                @endif
            </section>
        @endif
    </div>
@endsection
