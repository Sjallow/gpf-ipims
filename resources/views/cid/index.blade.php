@extends('layouts.app')

@section('title', 'CID Case Management')
@section('breadcrumb', 'Police Operations / CID / Case Management')
@section('page-title', 'Case Management')
@section('page-description', 'Register, investigate, prosecute and supervise police cases.')

@section('content')
<div class="space-y-6">
    @if(session('cid_action'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('cid_action') }}</div>
    @endif

    <section>
        <h2 class="text-lg font-bold text-[#10243A]">1. Case Management Dashboard</h2>
        <div class="mt-4 grid gap-4 sm:grid-cols-2 xl:grid-cols-7">
            @foreach([
                ['Total registered cases', $metrics['total'], 'All cases'],
                ['New cases', $metrics['new'], 'Today'],
                ['Under investigation', $metrics['investigating'], 'Active'],
                ['Pending supervisor approval', $metrics['pending_approval'], 'Awaiting review'],
                ['Forwarded for prosecution', $metrics['prosecution'], 'Court process'],
                ['Cases concluded', $metrics['concluded'], 'Finalized'],
                ['Overdue investigations', $metrics['overdue'], 'Past due'],
            ] as [$label, $value, $description])
                <article class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ $label }}</p>
                    <p class="mt-3 text-3xl font-bold text-[#10243A]">{{ number_format($value) }}</p>
                    <p class="mt-1 text-xs text-slate-400">{{ $description }}</p>
                </article>
            @endforeach
        </div>
    </section>

    <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-bold text-[#10243A]">2. Case Registration</h2>
        @if(auth()->user()->hasPermission('cases.create'))
            <form method="POST" action="{{ route('cid.cases.store') }}" class="mt-5 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                @csrf
                @foreach([
                    ['title','Case title','text',''],
                    ['category','Nature of offence','text',''],
                    ['offence_nature','Offence category','text',''],
                    ['date_reported','Date reported','date',''],
                    ['reporting_officer','Reporting officer','text',''],
                    ['investigating_officer','Investigating officer','text',''],
                    ['assigned_investigator','Assigned investigator','text',''],
                    ['investigation_team','Investigation team (comma separated)','text',''],
                    ['investigation_due_at','Investigation due date','date',''],
                    ['complaintant_name','Complainant name','text',''],
                    ['complaintant_contact','Complainant contact','text',''],
                    ['complaintant_address','Complainant address','text',''],
                    ['victim_name','Victim name','text',''],
                    ['victim_contact','Victim contact','text',''],
                    ['victim_address','Victim address','text',''],
                    ['suspect_name','Suspect name','text',''],
                    ['suspect_contact','Suspect contact','text',''],
                    ['suspect_address','Suspect address','text',''],
                    ['incident_location','Incident location','text',''],
                ] as [$name,$label,$type,$placeholder])
                    <div>
                        <label for="{{ $name }}" class="mb-2 block text-sm font-semibold text-slate-700">{{ $label }}</label>
                        <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name) }}" @if(in_array($name,['title','category','investigating_officer'])) required @endif placeholder="{{ $placeholder }}" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                    </div>
                @endforeach
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">Region</label>
                    <select name="region_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                        <option value="">Select region</option>
                        @foreach($regions as $region)<option value="{{ $region->id }}">{{ $region->name }}</option>@endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">Reporting police station</label>
                    <select name="police_station_id" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                        <option value="">Select station</option>
                        @foreach($policeStations as $station)<option value="{{ $station->id }}">{{ $station->name }}</option>@endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">Case confidentiality classification</label>
                    <select name="confidentiality" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                        <option value="internal">Internal</option>
                        <option value="confidential">Confidential</option>
                        <option value="restricted">Restricted</option>
                    </select>
                </div>
                <div class="md:col-span-2 xl:col-span-3">
                    <label class="mb-2 block text-sm font-semibold text-slate-700">Initial statement</label>
                    <textarea name="initial_statement" rows="3" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">{{ old('initial_statement') }}</textarea>
                </div>
                <div class="md:col-span-2 xl:col-span-3">
                    <label class="mb-2 block text-sm font-semibold text-slate-700">Initial summary</label>
                    <textarea name="summary" required rows="3" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">{{ old('summary') }}</textarea>
                </div>
                <div class="md:col-span-2 xl:col-span-3 flex justify-end">
                    <button class="rounded-lg bg-[#10243A] px-5 py-3 text-sm font-semibold text-white">Register case</button>
                </div>
            </form>
        @endif
    </section>

    <section class="grid gap-6 xl:grid-cols-2">
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-bold text-[#10243A]">3. Investigation Management</h2>
            <form method="POST" action="{{ route('cid.cases.investigation', $cases->first() ?? 0) }}" class="mt-5 space-y-4">
                @csrf
                <select name="case_id" onchange="this.form.action=this.form.action.replace(/\/cases\/[^/]+\/investigation/, '/cases/'+this.value+'/investigation')" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                    <option value="">Select case</option>
                    @foreach($cases as $case)<option value="{{ $case->id }}">{{ $case->case_number }} — {{ $case->title }}</option>@endforeach
                </select>
                <select name="activity_type" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                    <option>Investigation diary</option><option>Suspect interview</option><option>Witness statement</option><option>Evidence collected</option><option>Investigation activity</option><option>Outstanding task</option>
                </select>
                <input name="activity_at" type="datetime-local" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                <input name="officer" placeholder="Officer" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                <textarea name="details" required rows="3" placeholder="Activity details / statement / evidence / finding" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm"></textarea>
                <textarea name="investigation_findings" rows="2" placeholder="Investigation findings" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm"></textarea>
                <textarea name="outstanding_tasks" rows="2" placeholder="Outstanding tasks" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm"></textarea>
                <button class="rounded-lg bg-[#10243A] px-4 py-2.5 text-sm font-semibold text-white">Record investigation activity</button>
            </form>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-bold text-[#10243A]">4. Evidence Management</h2>
            <p class="mt-2 text-sm text-slate-500">Evidence reference, category, description, collection details, storage, photographs and chain-of-custody are managed in the Evidence Registry.</p>
            <a href="{{ route('evidence.index') }}" class="mt-4 inline-flex rounded-lg border border-[#10243A] px-4 py-2.5 text-sm font-semibold text-[#10243A]">Open Evidence Registry</a>
            @if($evidences->isNotEmpty())
                <form method="POST" action="{{ route('cid.evidence.custody', $evidences->first()) }}" class="mt-6 space-y-3">
                    @csrf
                    <select name="evidence_id" onchange="this.form.action=this.form.action.replace(/\/evidence\/[^/]+\/custody/, '/evidence/'+this.value+'/custody')" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                        @foreach($evidences as $evidence)<option value="{{ $evidence->id }}">{{ $evidence->exhibit_number }} — {{ $evidence->name }}</option>@endforeach
                    </select>
                    <input name="handled_at" type="datetime-local" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                    <input name="from_person" placeholder="From person" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                    <input name="to_person" required placeholder="To person" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                    <input name="location" required placeholder="Custody location" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                    <textarea name="remarks" rows="2" placeholder="Custody remarks" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm"></textarea>
                    <button class="rounded-lg bg-[#10243A] px-4 py-2.5 text-sm font-semibold text-white">Add custody event</button>
                </form>
            @endif
        </div>
    </section>

    <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-bold text-[#10243A]">5. Prosecution and Court</h2>
        <form method="POST" action="{{ route('cid.cases.prosecution', $cases->first() ?? 0) }}" class="mt-5 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            @csrf
            <select name="case_id" onchange="this.form.action=this.form.action.replace(/\/cases\/[^/]+\/prosecution/, '/cases/'+this.value+'/prosecution')" required class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                <option value="">Select case</option>@foreach($cases as $case)<option value="{{ $case->id }}">{{ $case->case_number }}</option>@endforeach
            </select>
            <input name="prosecutor_information" placeholder="Prosecutor information" class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
            <input name="date_forwarded" type="date" class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
            <input name="court_name" placeholder="Court name" class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
            <input name="court_case_number" placeholder="Court case number" class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
            <input name="hearing_dates" placeholder="Hearing dates (comma separated)" class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
            <input name="court_decisions" placeholder="Court decisions (comma separated)" class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
            <textarea name="final_outcome" rows="3" placeholder="Final outcome" class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm md:col-span-2 xl:col-span-3"></textarea>
            <div class="md:col-span-2 xl:col-span-3 flex justify-end"><button class="rounded-lg bg-[#10243A] px-5 py-3 text-sm font-semibold text-white">Save prosecution / court record</button></div>
        </form>
    </section>

    <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-bold text-[#10243A]">6. Command and Supervisory Dashboard</h2>
        <div class="mt-5 grid gap-6 lg:grid-cols-3">
            <div><h3 class="font-semibold text-[#10243A]">Cases by region</h3>@foreach($command['regions'] as $region)<p class="mt-2 flex justify-between text-sm"><span>{{ $region->name }}</span><b>{{ $region->cases_count }}</b></p>@endforeach</div>
            <div>
                <h3 class="font-semibold text-[#10243A]">Cases by division / station</h3>
                @foreach($command['divisions'] as $item)
                    <p class="mt-2 flex justify-between text-sm"><span>{{ $item->division }}</span><b>{{ $item->total }}</b></p>
                @endforeach
                @foreach($command['stations'] as $item)
                    <p class="mt-2 flex justify-between text-sm"><span>{{ $item->station }}</span><b>{{ $item->total }}</b></p>
                @endforeach
            </div>
            <div>
                <h3 class="font-semibold text-[#10243A]">Offence / investigator performance</h3>
                @foreach($command['offence_categories'] as $item)
                    <p class="mt-2 flex justify-between text-sm"><span>{{ $item->category }}</span><b>{{ $item->total }}</b></p>
                @endforeach
                @foreach($command['investigator_performance'] as $item)
                    <p class="mt-2 flex justify-between text-sm"><span>{{ $item->assigned_investigator }}</span><b>{{ $item->total }} cases</b></p>
                @endforeach
            </div>
        </div>
    </section>

    <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-bold text-[#10243A]">Active cases</h2>
        <div class="mt-4 overflow-x-auto">
            <table class="w-full min-w-[760px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Case</th>
                        <th class="px-4 py-3">Reported</th>
                        <th class="px-4 py-3">Officer</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Supervisor</th>
                        <th class="px-4 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($cases as $case)
                        <tr>
                            <td class="px-4 py-3 font-semibold">
                                <a href="{{ route('cid.cases.show', $case) }}" class="text-[#10243A] underline decoration-slate-300 hover:decoration-[#10243A]">{{ $case->case_number }}</a>
                                <br><span class="text-xs font-normal text-slate-500">{{ $case->title }}</span>
                            </td>
                            <td class="px-4 py-3">{{ optional($case->date_reported)->format('Y-m-d') ?? '—' }}</td>
                            <td class="px-4 py-3">{{ $case->assigned_investigator ?? $case->investigating_officer }}</td>
                            <td class="px-4 py-3">{{ str($case->status)->headline() }}</td>
                            <td class="px-4 py-3">{{ str($case->supervisor_status)->headline() }}</td>
                            <td class="px-4 py-3">
                                <div class="flex gap-2">
                                    @if($case->supervisor_status === 'pending')
                                        <form method="POST" action="{{ route('cid.cases.approve',$case) }}">
                                            @csrf
                                            <button class="text-xs font-semibold text-emerald-700">Approve</button>
                                        </form>
                                    @endif
                                    @if($case->status !== 'concluded')
                                        <form method="POST" action="{{ route('cid.cases.conclude',$case) }}">
                                            @csrf
                                            <button class="text-xs font-semibold text-red-700">Conclude</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">No cases registered.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    @if(auth()->user()->hasPermission('cases.submit_oic') || auth()->user()->hasPermission('cases.oic_review'))
        <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h2 class="text-lg font-bold text-[#10243A]">OIC Case Review</h2>
                    <p class="mt-2 text-sm text-slate-500">Submit completed investigation files for OIC review, or open an existing case file for an OIC decision.</p>
                </div>
                <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-900">Supervisory review workflow</span>
            </div>
            <div class="mt-5 overflow-x-auto">
                <table class="w-full min-w-[720px] text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-4 py-3">Case</th>
                            <th class="px-4 py-3">OIC status</th>
                            <th class="px-4 py-3">Next authority</th>
                            <th class="px-4 py-3">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse($cases as $case)
                            <tr>
                                <td class="px-4 py-3">
                                    <p class="font-semibold text-[#10243A]">{{ $case->case_number }}</p>
                                    <p class="text-xs text-slate-500">{{ $case->title }}</p>
                                </td>
                                <td class="px-4 py-3">{{ str($case->oic_status)->headline() }}</td>
                                <td class="px-4 py-3">{{ $case->next_authority ? str($case->next_authority)->headline() : '—' }}</td>
                                <td class="px-4 py-3">
                                    <a href="{{ route('cid.cases.show', ['case' => $case, 'tab' => 'case-file']) }}" class="inline-flex rounded-lg bg-[#10243A] px-4 py-2 text-xs font-semibold text-white">Open Case File</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-4 py-8 text-center text-slate-500">No cases available for OIC review.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if(auth()->user()->hasPermission('cases.oic_review'))
                <div class="mt-5 flex justify-end">
                    <a href="{{ route('cid.oic-review') }}" class="rounded-lg border border-[#10243A] px-4 py-2.5 text-sm font-semibold text-[#10243A]">Open OIC Review Dashboard</a>
                </div>
            @endif
        </section>
    @endif
</div>
@endsection
