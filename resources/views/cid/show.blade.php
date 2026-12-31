@extends('layouts.app')

@section('title', 'CID Case Details')
@section('breadcrumb', 'Police Operations / CID / Case Details')
@section('page-title', $case->case_number)
@section('page-description', $case->title)

@section('content')
<div class="space-y-6">
    @if(session('statement_action'))
        <div id="statement-success-toast"
             role="status"
             aria-live="polite"
             class="fixed right-6 top-24 z-[60] flex max-w-sm items-start gap-3 rounded-xl border border-emerald-300 bg-emerald-50 px-5 py-4 shadow-xl text-emerald-900">
            <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-emerald-600 text-sm font-bold text-white">✓</span>
            <p class="flex-1 font-semibold">{{ session('statement_action') }}</p>
            <button type="button"
                    id="statement-success-dismiss"
                    aria-label="Dismiss notification"
                    class="ml-2 text-xl leading-none text-emerald-700 hover:text-emerald-950">×</button>
        </div>
        <script>
            (() => {
                const toast = document.getElementById('statement-success-toast');
                const dismiss = document.getElementById('statement-success-dismiss');
                if (!toast) return;

                const closeToast = () => toast.remove();
                dismiss?.addEventListener('click', closeToast);
                window.setTimeout(closeToast, 5000);
            })();
        </script>
    @endif
    @if(session('oic_action'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('oic_action') }}</div>
    @endif

    <div class="flex gap-2 border-b border-slate-200">
        <a href="{{ route('cid.cases.show', ['case' => $case, 'tab' => 'overview']) }}" class="px-4 py-3 text-sm font-semibold {{ request('tab', 'overview') !== 'statements' ? 'border-b-2 border-[#10243A] text-[#10243A]' : 'text-slate-500' }}">Overview</a>
        <a href="{{ route('cid.cases.show', ['case' => $case, 'tab' => 'statements']) }}" class="px-4 py-3 text-sm font-semibold {{ request('tab') === 'statements' ? 'border-b-2 border-[#10243A] text-[#10243A]' : 'text-slate-500' }}">Statement Management</a>
        @if(auth()->user()->hasPermission('cases.submit_oic') || auth()->user()->hasPermission('cases.oic_review'))
            <a href="{{ route('cid.cases.show', ['case' => $case, 'tab' => 'case-file']) }}" class="px-4 py-3 text-sm font-semibold {{ request('tab') === 'case-file' ? 'border-b-2 border-[#10243A] text-[#10243A]' : 'text-slate-500' }}">Case File Compilation</a>
        @endif
        @if(auth()->user()->hasPermission('cases.submit_oic') || auth()->user()->hasPermission('cases.oic_review'))
            <a href="{{ route('cid.cases.show', ['case' => $case, 'tab' => 'oic']) }}" class="px-4 py-3 text-sm font-semibold {{ request('tab') === 'oic' ? 'border-b-2 border-[#10243A] text-[#10243A]' : 'text-slate-500' }}">OIC Case Review</a>
        @endif
    </div>

    @if(request('tab') === 'oic')
        <section class="space-y-6">
            @if(auth()->user()->hasPermission('cases.oic_review') || auth()->user()->hasPermission('cases.submit_oic'))
                @if($case->oic_status === 'submitted')
                    <div class="rounded-xl border border-amber-200 bg-amber-50 p-6 shadow-sm">
                        <h2 class="text-lg font-bold text-[#10243A]">OIC decision</h2>
                        <form method="POST" action="{{ route('cid.cases.oic-decision', $case) }}" class="mt-5 grid gap-4 md:grid-cols-2">
                            @csrf
                            <select name="decision" required class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                                <option value="">Select decision</option>
                                <option value="approve_forward">Approve and forward case</option>
                                <option value="return_investigation">Return for further investigation</option>
                                <option value="request_additional_statements">Request additional statements</option>
                                <option value="request_additional_evidence">Request additional evidence</option>
                                <option value="request_corrections">Request corrections / missing documentation</option>
                            </select>
                            <select name="next_authority" class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                                <option value="">Next authority (required when approving)</option>
                                <option value="cid_supervisory">CID Supervisory Review</option>
                            </select>
                            <textarea name="comments" required rows="5" placeholder="Review comments and reasons" class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm md:col-span-2"></textarea>
                            <textarea name="reason" rows="4" placeholder="Reason for returning the case (required when returning)" class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm md:col-span-2"></textarea>
                            <div class="md:col-span-2 flex justify-end"><button class="rounded-lg bg-[#10243A] px-5 py-3 text-sm font-semibold text-white">Record OIC decision</button></div>
                        </form>
                    </div>
                @endif
            @endif

            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-bold text-[#10243A]">OIC review status</h2>
                <div class="mt-4 grid gap-4 md:grid-cols-3">
                    <p><span class="text-slate-500">Current status:</span> <b>{{ str($case->oic_status)->headline() }}</b></p>
                    <p><span class="text-slate-500">Submitted:</span> <b>{{ optional($case->oic_submitted_at)->format('Y-m-d H:i') ?? '—' }}</b></p>
                    <p><span class="text-slate-500">Next authority:</span> <b>{{ $case->next_authority ? str($case->next_authority)->headline() : '—' }}</b></p>
                </div>
            </div>

            @forelse($submissions as $submission)
                <article class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="flex flex-wrap justify-between gap-3">
                        <div><p class="font-bold text-[#10243A]">{{ $submission->submission_reference }}</p><p class="text-sm text-slate-500">Submitted by {{ $submission->submitter?->name }} at {{ $submission->submitted_at->format('Y-m-d H:i') }}</p></div>
                        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold">{{ str($submission->status)->headline() }}</span>
                    </div>
                    <details class="mt-4">
                        <summary class="cursor-pointer text-sm font-semibold text-[#10243A]">Submitted case-file snapshot</summary>
                        <div class="mt-3 grid gap-3 text-sm md:grid-cols-2">
                            <p><b>Original complaint:</b> {{ json_encode($submission->case_file['complaint'] ?? []) }}</p>
                            <p><b>Suspect information:</b> {{ json_encode($submission->case_file['suspect_information'] ?? []) }}</p>
                            <p><b>Statements:</b> {{ count($submission->case_file['statements'] ?? []) }}</p>
                            <p><b>Evidence records:</b> {{ count($submission->case_file['evidence_records'] ?? []) }}</p>
                            <p><b>Investigation diary entries:</b> {{ count($submission->case_file['investigation_diary'] ?? []) }}</p>
                            <p><b>Case-file SHA-256:</b> {{ $submission->case_file_hash['hash'] ?? '—' }}</p>
                        </div>
                        <div class="mt-4 whitespace-pre-wrap rounded-lg bg-slate-50 p-4 text-sm"><b>Investigation report:</b>\n{{ $submission->investigation_report }}</div>
                        @if(auth()->user()->hasPermission('cases.oic_review'))
                            <a href="{{ route('cid.submissions.case-file.pdf', $submission) }}" target="_blank" class="mt-4 inline-flex rounded-lg border border-[#10243A] px-4 py-2 text-xs font-semibold text-[#10243A]">Download Submitted Version PDF</a>
                        @endif
                    </details>
                    @foreach($submission->decisions->sortByDesc('decided_at') as $decision)
                        <div class="mt-4 rounded-lg border border-slate-200 p-4 text-sm">
                            <p><b>{{ str($decision->decision)->headline() }}</b> by {{ $decision->reviewingOfficer?->name }} at {{ $decision->decided_at->format('Y-m-d H:i') }}</p>
                            <p class="mt-2 text-slate-600">{{ $decision->comments }}</p>
                            @if($decision->reason)<p class="mt-2"><b>Return reason:</b> {{ $decision->reason }}</p>@endif
                            @if($decision->next_authority)<p class="mt-2"><b>Next authority:</b> {{ str($decision->next_authority)->headline() }}</p>@endif
                        </div>
                    @endforeach
                </article>
            @empty
                <div class="rounded-xl border border-slate-200 bg-white p-8 text-center text-sm text-slate-500">No completed investigation file has been submitted to the OIC.</div>
            @endforelse
        </section>
    @elseif(request('tab') === 'case-file')
        <section class="space-y-6">
            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-bold text-[#10243A]">Case File Compilation</h2>
                        <p class="mt-2 text-sm text-slate-500">Automatically organized from the original case, statements, evidence, diary, activities and investigation report.</p>
                    </div>
                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold">{{ str($case->workflow_status)->headline() }}</span>
                </div>
                <div class="mt-5 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                    @foreach($caseFileComponents as $component)
                        <article class="rounded-lg border border-slate-200 p-4">
                            <div class="flex items-start justify-between gap-3">
                                <p class="text-sm font-semibold text-[#10243A]">{{ $component['label'] }}</p>
                                <span class="rounded-full px-2 py-1 text-xs font-semibold {{ $component['status'] === 'available' ? 'bg-emerald-100 text-emerald-800' : ($component['status'] === 'pending_verification' ? 'bg-blue-100 text-blue-800' : ($component['status'] === 'incomplete' ? 'bg-amber-100 text-amber-900' : 'bg-red-100 text-red-800')) }}">{{ str($component['status'])->headline() }}</span>
                            </div>
                            <p class="mt-2 text-xs text-slate-500">{{ $component['notes'] ?: ($component['count'] !== null ? $component['count'].' record(s)' : ($component['available'] ? 'Recorded' : 'Not recorded')) }}</p>
                        </article>
                    @endforeach
                </div>
            </div>

            @if(auth()->user()->hasPermission('cases.case_file_requirements'))
                <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h2 class="text-lg font-bold text-[#10243A]">Outstanding Case-File Requirements</h2>
                    <p class="mt-2 text-sm text-slate-500">Requirements depend on the circumstances and applicable GPF procedures. Statement categories are not automatically mandatory.</p>
                    <div class="mt-5 grid gap-4 md:grid-cols-2">
                        @foreach($caseFileComponents as $component)
                            <form method="POST" action="{{ route('cid.cases.case-file.requirement', $case) }}" class="rounded-lg border border-slate-200 p-4">
                                @csrf
                                <input type="hidden" name="component_key" value="{{ $component['key'] }}">
                                <p class="font-semibold text-[#10243A]">{{ $component['label'] }}</p>
                                <select name="status" required class="mt-3 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                                    @foreach(['available','missing','incomplete','pending_verification'] as $status)
                                        <option value="{{ $status }}" @selected($component['status'] === $status)>{{ str($status)->headline() }}</option>
                                    @endforeach
                                </select>
                                <textarea name="notes" rows="2" placeholder="Outstanding requirement / reason" class="mt-3 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ $component['notes'] }}</textarea>
                                <button class="mt-3 rounded-lg bg-[#10243A] px-4 py-2 text-xs font-semibold text-white">Update status</button>
                            </form>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-bold text-[#10243A]">Case File Preview</h2>
                <div class="mt-4 space-y-5">
                    <section class="rounded-lg border border-slate-200 p-5">
                        <h3 class="font-bold text-[#10243A]">Case particulars</h3>
                        <div class="mt-3 grid gap-3 text-sm md:grid-cols-2 xl:grid-cols-3">
                            <p><b>Case reference:</b> {{ $case->case_number }}</p>
                            <p><b>Title:</b> {{ $case->title }}</p>
                            <p><b>Category:</b> {{ $case->category }}</p>
                            <p><b>Reported:</b> {{ optional($case->date_reported)->format('Y-m-d') ?? '—' }}</p>
                            <p><b>Region:</b> {{ $case->region?->name ?? '—' }}</p>
                            <p><b>Police station:</b> {{ $case->policeStation?->name ?? '—' }}</p>
                            <p><b>Investigating officer:</b> {{ $case->assigned_investigator ?? $case->investigating_officer }}</p>
                            <p><b>Registered by:</b> {{ $case->registeredBy?->name ?? '—' }}</p>
                        </div>
                    </section>
                    <section class="rounded-lg border border-slate-200 p-5">
                        <h3 class="font-bold text-[#10243A]">Complaint information</h3>
                        <div class="mt-3 grid gap-3 text-sm md:grid-cols-2">
                            <p><b>Incident location:</b> {{ $case->incident_location ?? '—' }}</p>
                            <p><b>Reporting officer:</b> {{ $case->reporting_officer ?? '—' }}</p>
                            <p class="md:col-span-2"><b>Initial statement:</b> {{ $case->initial_statement ?? '—' }}</p>
                        </div>
                    </section>
                    <section class="rounded-lg border border-slate-200 p-5">
                        <h3 class="font-bold text-[#10243A]">Complainant and victim particulars</h3>
                        <div class="mt-3 grid gap-3 text-sm md:grid-cols-2">
                            <p><b>Complainant:</b> {{ $case->complaintant['name'] ?? '—' }} · {{ $case->complaintant['contact'] ?? '' }} · {{ $case->complaintant['address'] ?? '' }}</p>
                            <p><b>Victim:</b> {{ $case->victim['name'] ?? '—' }} · {{ $case->victim['contact'] ?? '' }} · {{ $case->victim['address'] ?? '' }}</p>
                        </div>
                    </section>
                    <section class="rounded-lg border border-slate-200 p-5">
                        <h3 class="font-bold text-[#10243A]">Suspect and witness particulars</h3>
                        <div class="mt-3 grid gap-3 text-sm md:grid-cols-2">
                            <p><b>Suspect:</b> {{ $case->suspect['name'] ?? '—' }} · {{ $case->suspect['contact'] ?? '' }} · {{ $case->suspect['address'] ?? '' }}</p>
                            @foreach($case->persons()->whereIn('person_type',['witness','suspect'])->get() as $person)
                                <p><b>{{ str($person->person_type)->headline() }}:</b> {{ $person->name }} · {{ $person->contact ?? '' }} · {{ $person->address ?? '' }}</p>
                            @endforeach
                        </div>
                    </section>
                    <section class="rounded-lg border border-slate-200 p-5">
                        <h3 class="font-bold text-[#10243A]">Statements</h3>
                        @forelse($caseFile['statements'] ?? [] as $statement)
                            <article class="mt-3 rounded-lg bg-slate-50 p-4 text-sm">
                                <p><b>{{ $statement['reference_number'] ?? '—' }}</b> · {{ str($statement['category'] ?? '')->headline() }} · {{ str($statement['status'] ?? '')->headline() }}</p>
                                <p class="mt-1 text-slate-600">{{ $statement['person']['name'] ?? 'Person not recorded' }} · {{ $statement['obtained_at'] ?? '—' }} · {{ $statement['location'] ?? '—' }}</p>
                                <p class="mt-1"><b>Officer:</b> {{ $statement['recording_officer_name'] ?? '—' }} · <b>Language:</b> {{ $statement['language'] ?? '—' }}</p>
                                <p class="mt-2 whitespace-pre-wrap">{{ $statement['statement_text'] ?? '' }}</p>
                            </article>
                        @empty
                            <p class="mt-3 text-sm text-slate-500">No statements recorded.</p>
                        @endforelse
                    </section>
                    <section class="rounded-lg border border-slate-200 p-5">
                        <h3 class="font-bold text-[#10243A]">Evidence register</h3>
                        @forelse($caseFile['evidence_records'] ?? [] as $evidence)
                            <p class="mt-3 text-sm"><b>{{ $evidence['exhibit_number'] ?? '—' }}</b> · {{ $evidence['name'] ?? '—' }} · {{ $evidence['evidence_type'] ?? '—' }} · Collected {{ $evidence['collected_at'] ?? '—' }}</p>
                        @empty
                            <p class="mt-3 text-sm text-slate-500">No evidence records.</p>
                        @endforelse
                    </section>
                    <section class="rounded-lg border border-slate-200 p-5">
                        <h3 class="font-bold text-[#10243A]">Investigation diary</h3>
                        @forelse($caseFile['investigation_diary'] ?? [] as $entry)
                            <p class="mt-3 text-sm"><b>{{ $entry['activity_at'] ?? '—' }}</b> · {{ $entry['activity_type'] ?? '—' }} · {{ $entry['officer'] ?? '—' }} · {{ $entry['details'] ?? '' }}</p>
                        @empty
                            <p class="mt-3 text-sm text-slate-500">No diary entries.</p>
                        @endforelse
                    </section>
                    <section class="rounded-lg border border-slate-200 p-5">
                        <h3 class="font-bold text-[#10243A]">Investigation activities</h3>
                        @forelse($caseFile['investigation_activities'] ?? [] as $activity)
                            <p class="mt-3 text-sm"><b>{{ $activity['status'] ?? '—' }}</b> · {{ $activity['officer'] ?? '—' }} · {{ $activity['summary'] ?? '' }}</p>
                        @empty
                            <p class="mt-3 text-sm text-slate-500">No investigation activities.</p>
                        @endforelse
                    </section>
                    <section class="rounded-lg border border-slate-200 p-5">
                        <h3 class="font-bold text-[#10243A]">Investigation findings</h3>
                        <p class="mt-3 whitespace-pre-wrap text-sm">{{ $caseFile['investigation_findings'] ?? 'No findings recorded.' }}</p>
                    </section>
                    <section class="rounded-lg border border-slate-200 p-5">
                        <h3 class="font-bold text-[#10243A]">Final investigation report</h3>
                        <p class="mt-3 whitespace-pre-wrap text-sm">{{ $caseFile['investigation_report'] ?? 'No final report prepared.' }}</p>
                    </section>
                </div>
                <div class="mt-5 flex flex-wrap gap-3">
                    @if(auth()->user()->hasPermission('cases.submit_oic'))
                        <a href="{{ route('cid.cases.case-file.pdf', $case) }}" target="_blank" class="rounded-lg border border-[#10243A] px-4 py-2.5 text-sm font-semibold text-[#10243A]">Generate PDF Case File</a>
                    @endif
                    @if($currentSubmission)
                        <a href="{{ route('cid.submissions.case-file.pdf', $currentSubmission) }}" target="_blank" class="rounded-lg border border-emerald-700 px-4 py-2.5 text-sm font-semibold text-emerald-800">Download Submitted Version PDF</a>
                    @endif
                </div>
            </div>

            @if(auth()->user()->hasPermission('cases.submit_oic'))
                <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h2 class="text-lg font-bold text-[#10243A]">Prepare Investigation Report</h2>
                    <form method="POST" action="{{ route('cid.cases.prepare-report', $case) }}" class="mt-5 space-y-4">
                        @csrf
                        <textarea name="investigation_report" required rows="12" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">{{ old('investigation_report', $case->investigation_report) }}</textarea>
                        <button class="rounded-lg bg-[#10243A] px-5 py-3 text-sm font-semibold text-white">Mark Investigation Report Prepared</button>
                    </form>
                </div>
                <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h2 class="text-lg font-bold text-[#10243A]">Submit Completed Case File to OIC</h2>
                    <p class="mt-2 text-sm text-slate-500">Submission creates an immutable version and records the submitting officer, date/time and receiving OIC.</p>
                    <form method="POST" action="{{ route('cid.cases.submit-oic', $case) }}" class="mt-5 grid gap-4 md:grid-cols-2">
                        @csrf
                        <select name="receiving_oic_id" required class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                            <option value="">Select receiving OIC</option>
                            @foreach($oicUsers as $oic)<option value="{{ $oic->id }}">{{ $oic->name }} — {{ $oic->email }}</option>@endforeach
                        </select>
                        <textarea name="investigation_report" required rows="12" class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm md:col-span-2">{{ old('investigation_report', $case->investigation_report) }}</textarea>
                        <label class="md:col-span-2 flex items-start gap-3 text-sm text-slate-700">
                            <input type="checkbox" name="submission_confirmed" value="1" required class="mt-1">
                            <span>I confirm the receiving OIC, case-file checklist and outstanding requirements have been reviewed. This submission creates an immutable case-file version.</span>
                        </label>
                        <div class="md:col-span-2 flex justify-end"><button class="rounded-lg bg-[#10243A] px-5 py-3 text-sm font-semibold text-white">Submit to OIC</button></div>
                    </form>
                </div>
            @endif
            @if(($case->cid_official_stage === null || ($case->cid_official_stage === 'registering_officer' && $case->cid_official_status === 'awaiting_resubmission')) && auth()->user()->hasPermission('cid.supervisory.review'))
                <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h2 class="text-lg font-bold text-[#10243A]">{{ $case->cid_official_stage ? 'Correct and Resubmit Official Case File' : 'Submit Official Case File to In-Charge' }}</h2>
                    <form method="POST" action="{{ route('cid.supervisory-review.submit', $case) }}" class="mt-5 grid gap-4 md:grid-cols-2">
                        @csrf
                        <select name="receiving_authority_id" required class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                            <option value="">Select receiving In-Charge</option>
                            @foreach($users as $user)<option value="{{ $user->id }}">{{ $user->name }} — {{ $user->email }}</option>@endforeach
                        </select>
                        <label class="md:col-span-2 flex items-start gap-3 text-sm text-slate-700"><input type="checkbox" name="submission_confirmed" value="1" required class="mt-1"><span>I confirm this immutable case-file version is ready for In-Charge review.</span></label>
                        <div class="md:col-span-2 flex justify-end"><button class="rounded-lg bg-[#10243A] px-5 py-3 text-sm font-semibold text-white">{{ $case->cid_official_stage ? 'Resubmit Corrected File' : 'Submit to In-Charge' }}</button></div>
                    </form>
                </div>
            @endif
        </section>
    @elseif(request('tab') !== 'statements')
        <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
                <div><p class="text-xs uppercase text-slate-500">Case number</p><p class="mt-1 font-semibold">{{ $case->case_number }}</p></div>
                <div><p class="text-xs uppercase text-slate-500">Category</p><p class="mt-1 font-semibold">{{ $case->category }}</p></div>
                <div><p class="text-xs uppercase text-slate-500">Legacy administrative status</p><p class="mt-1 font-semibold">{{ str($case->status)->headline() }}</p></div>
                <div><p class="text-xs uppercase text-slate-500">Administrative status</p><p class="mt-1 font-semibold">{{ $case->administrative_status ? str($case->administrative_status)->headline() : 'Historical record — not reconciled' }}</p></div>
                <div><p class="text-xs uppercase text-slate-500">Investigation workflow</p><p class="mt-1 font-semibold">{{ str($case->workflow_status)->headline() }}</p></div>
                <div><p class="text-xs uppercase text-slate-500">Supervisory approval</p><p class="mt-1 font-semibold">{{ str($case->supervisor_status)->headline() }}</p></div>
                <div><p class="text-xs uppercase text-slate-500">OIC status</p><p class="mt-1 font-semibold">{{ str($case->oic_status)->headline() }}</p></div>
                <div><p class="text-xs uppercase text-slate-500">Final disposition</p><p class="mt-1 font-semibold">{{ $case->final_disposition ? str($case->final_disposition)->headline() : 'Not recorded' }}</p></div>
                <div><p class="text-xs uppercase text-slate-500">Region</p><p class="mt-1 font-semibold">{{ $case->region?->name ?? '—' }}</p></div>
                <div><p class="text-xs uppercase text-slate-500">Police station</p><p class="mt-1 font-semibold">{{ $case->policeStation?->name ?? '—' }}</p></div>
                <div><p class="text-xs uppercase text-slate-500">Investigating officer</p><p class="mt-1 font-semibold">{{ $case->assigned_investigator ?? $case->investigating_officer }}</p></div>
                <div class="md:col-span-2 xl:col-span-3"><p class="text-xs uppercase text-slate-500">Summary</p><p class="mt-1 text-sm text-slate-700">{{ $case->summary }}</p></div>
            </div>
        </section>
    @else
        <section class="space-y-6">
            @if(!$canViewStatements)
                <div class="rounded-xl border border-amber-200 bg-amber-50 p-5 text-sm text-amber-900">You do not have permission to view statements for this case.</div>
            @else
                <div class="rounded-xl border border-blue-200 bg-blue-50 p-5 text-sm text-blue-900">
                    Cautionary statement procedures must follow officially approved GPF and applicable legal requirements. This system records procedure details only and does not determine validity or admissibility.
                </div>

                @if(auth()->user()->hasPermission('statements.create'))
                    <details class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                        <summary class="cursor-pointer font-semibold text-[#10243A]">Add complainant, witness or suspect person</summary>
                        <form method="POST" action="{{ route('cid.cases.persons.store', $case) }}" class="mt-5 grid gap-4 md:grid-cols-2">
                            @csrf
                            <select name="person_type" required class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm"><option value="">Person role</option><option>complainant</option><option>witness</option><option>suspect</option><option>victim</option></select>
                            <input name="name" required placeholder="Full name" class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                            <input name="contact" placeholder="Contact" class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                            <input name="address" placeholder="Address" class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                            <input name="identification" placeholder="Identification / reference" class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                            <textarea name="notes" rows="2" placeholder="Notes" class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm md:col-span-2"></textarea>
                            <div class="md:col-span-2 flex justify-end"><button class="rounded-lg bg-[#10243A] px-4 py-2.5 text-sm font-semibold text-white">Add person</button></div>
                        </form>
                    </details>

                    <details @if($errors->any() || old('category')) open @endif class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                        <summary class="cursor-pointer font-semibold text-[#10243A]">Record a new statement</summary>
                        <form method="POST" action="{{ route('cid.cases.statements.store', $case) }}" enctype="multipart/form-data" class="mt-5 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                            @csrf
                            @if($errors->any())
                                <div role="alert" class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 md:col-span-2 xl:col-span-3">
                                    <p class="font-semibold">The statement was not saved. Correct the following:</p>
                                    <ul class="mt-2 list-disc space-y-1 pl-5">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            <select id="statement-category" name="category" required class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                                <option value="">Statement category</option>
                                <option value="complainant" @selected(old('category') === 'complainant')>Complainant Statement</option>
                                <option value="witness" @selected(old('category') === 'witness')>Witness Statement</option>
                                <option value="voluntary" @selected(old('category') === 'voluntary')>Voluntary Statement</option>
                                <option value="cautionary" @selected(old('category') === 'cautionary')>Cautionary Statement</option>
                                <option value="additional" @selected(old('category') === 'additional')>Additional Statement</option>
                            </select>
                            <select id="statement-person" name="person_id" required class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                                <option value="">Relevant person</option>
                                @foreach($casePersons as $person)<option value="{{ $person->id }}" data-person-type="{{ $person->person_type }}" @selected((string) old('person_id') === (string) $person->id)>{{ str($person->person_type)->headline() }} — {{ $person->name }}</option>@endforeach
                            </select>
                            <p id="statement-person-guidance" class="text-xs text-slate-500 md:col-span-2 xl:col-span-3">Select a statement category to filter the relevant person.</p>
                            <select name="recording_officer_id" class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm"><option value="">Recording officer (user)</option>@foreach($users as $user)<option value="{{ $user->id }}" @selected((string) old('recording_officer_id') === (string) $user->id)>{{ $user->name }}</option>@endforeach</select>
                            <input name="recording_officer_name" required value="{{ old('recording_officer_name') }}" placeholder="Recording officer name" class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                            <select name="police_station_id" required class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm"><option value="">Police station</option>@foreach($policeStations as $station)<option value="{{ $station->id }}" @selected((string) old('police_station_id') === (string) $station->id)>{{ $station->name }}</option>@endforeach</select>
                            <input name="obtained_at" type="datetime-local" required value="{{ old('obtained_at') }}" class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                            <input name="location" required value="{{ old('location') }}" placeholder="Where obtained" class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                            <input name="language" required value="{{ old('language') }}" placeholder="Language used" class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                            <input name="interpreter_name" value="{{ old('interpreter_name') }}" placeholder="Interpreter name" class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                            <input name="interpreter_contact" value="{{ old('interpreter_contact') }}" placeholder="Interpreter contact" class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                            <textarea name="interpreter_details" rows="2" placeholder="Interpreter details / qualifications" class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm">{{ old('interpreter_details') }}</textarea>
                            <textarea name="statement_text" required rows="8" placeholder="Statement content" class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm md:col-span-2 xl:col-span-3">{{ old('statement_text') }}</textarea>
                            <div id="voluntary-procedure-section" data-category-section="voluntary" hidden class="grid gap-4 md:col-span-2 xl:col-span-3 md:grid-cols-2">
                                <textarea name="voluntary_procedure_details" rows="3" placeholder="Voluntary statement procedure details" class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm md:col-span-2">{{ old('voluntary_procedure_details') }}</textarea>
                                <select name="voluntary_consent_confirmed" class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm"><option value="">Voluntary consent confirmed?</option><option value="1" @selected(old('voluntary_consent_confirmed') === '1' || old('voluntary_consent_confirmed') === 1)>Yes</option><option value="0" @selected(old('voluntary_consent_confirmed') === '0' || old('voluntary_consent_confirmed') === 0)>No</option></select>
                            </div>
                            <div id="cautionary-procedure-section" data-category-section="cautionary" hidden class="grid gap-4 md:col-span-2 xl:col-span-3 md:grid-cols-2">
                                <textarea name="cautionary_procedure_details" rows="3" placeholder="Approved cautionary procedure details" class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm md:col-span-2">{{ old('cautionary_procedure_details') }}</textarea>
                                <select name="cautionary_warning_given" class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm"><option value="">Caution / warning given?</option><option value="1" @selected(old('cautionary_warning_given') === '1' || old('cautionary_warning_given') === 1)>Yes</option><option value="0" @selected(old('cautionary_warning_given') === '0' || old('cautionary_warning_given') === 0)>No</option></select>
                                <input name="cautionary_warning_at" type="datetime-local" value="{{ old('cautionary_warning_at') }}" class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                                <input name="cautionary_warning_language" value="{{ old('cautionary_warning_language') }}" placeholder="Warning language" class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                                <input name="cautionary_warning_by" value="{{ old('cautionary_warning_by') }}" placeholder="Officer who administered the warning" class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                                <textarea name="cautionary_rights_explanation" rows="3" placeholder="Rights explanation recorded" class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm md:col-span-2">{{ old('cautionary_rights_explanation') }}</textarea>
                            </div>
                            <select name="acknowledgement_status" required class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm"><option value="pending" @selected(old('acknowledgement_status', 'pending') === 'pending')>Acknowledgement pending</option><option value="acknowledged" @selected(old('acknowledgement_status') === 'acknowledged')>Acknowledged</option><option value="not_acknowledged" @selected(old('acknowledgement_status') === 'not_acknowledged')>Not acknowledged</option></select>
                            <select name="signature_status" required class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm"><option value="pending" @selected(old('signature_status', 'pending') === 'pending')>Signature pending</option><option value="signed" @selected(old('signature_status') === 'signed')>Signed</option><option value="not_signed" @selected(old('signature_status') === 'not_signed')>Not signed</option><option value="mark" @selected(old('signature_status') === 'mark')>Mark / thumb impression</option></select>
                            <input name="signed_at" type="datetime-local" value="{{ old('signed_at') }}" class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                            <input name="signed_by" value="{{ old('signed_by') }}" placeholder="Signed / acknowledged by" class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                            <select name="confidentiality" required class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm"><option value="internal" @selected(old('confidentiality', 'internal') === 'internal')>Internal</option><option value="confidential" @selected(old('confidentiality') === 'confidential')>Confidential</option><option value="restricted" @selected(old('confidentiality') === 'restricted')>Restricted</option></select>
                            <input name="original_document" type="file" accept=".pdf,.jpg,.jpeg,.png,.tiff,.doc,.docx" class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                            <div class="md:col-span-2 xl:col-span-3 flex justify-end"><button class="rounded-lg bg-[#10243A] px-5 py-3 text-sm font-semibold text-white">Save statement draft</button></div>
                        </form>
                        <script>
                            (() => {
                                const form = document.querySelector('form[action="{{ route('cid.cases.statements.store', $case) }}"]');
                                if (!form) return;

                                const category = form.querySelector('#statement-category');
                                const person = form.querySelector('#statement-person');
                                const guidance = form.querySelector('#statement-person-guidance');
                                const sections = {
                                    voluntary: form.querySelector('[data-category-section="voluntary"]'),
                                    cautionary: form.querySelector('[data-category-section="cautionary"]'),
                                };
                                const voluntaryDetails = form.querySelector('[name="voluntary_procedure_details"]');
                                const voluntaryConsent = form.querySelector('[name="voluntary_consent_confirmed"]');
                                const cautionaryDetails = form.querySelector('[name="cautionary_procedure_details"]');
                                const cautionaryWarningGiven = form.querySelector('[name="cautionary_warning_given"]');
                                const cautionaryWarningAt = form.querySelector('[name="cautionary_warning_at"]');
                                const cautionaryWarningLanguage = form.querySelector('[name="cautionary_warning_language"]');
                                const cautionaryWarningBy = form.querySelector('[name="cautionary_warning_by"]');
                                const cautionaryRights = form.querySelector('[name="cautionary_rights_explanation"]');
                                const personTypes = {
                                    complainant: 'complainant',
                                    witness: 'witness',
                                    voluntary: 'suspect',
                                    cautionary: 'suspect',
                                };
                                const guidanceText = {
                                    complainant: 'Select the relevant complainant person.',
                                    witness: 'Select the relevant witness person.',
                                    voluntary: 'Select the relevant suspect person for this voluntary statement.',
                                    cautionary: 'Select the relevant suspect person for this cautionary statement.',
                                    additional: 'Select the relevant complainant, witness or suspect person.',
                                };

                                const resetSection = (section) => {
                                    section.querySelectorAll('input, textarea, select').forEach((field) => {
                                        if (field.type === 'checkbox' || field.type === 'radio') {
                                            field.checked = false;
                                        } else if (field.tagName === 'SELECT') {
                                            field.selectedIndex = 0;
                                        } else {
                                            field.value = '';
                                        }
                                    });
                                };

                                const applyCategory = () => {
                                    const selected = category.value;
                                    const requiredPersonType = personTypes[selected];

                                    Object.entries(sections).forEach(([name, section]) => {
                                        const visible = selected === name;
                                        section.hidden = !visible;
                                        if (!visible) resetSection(section);
                                    });

                                    voluntaryDetails.required = selected === 'voluntary';
                                    voluntaryConsent.required = selected === 'voluntary';
                                    cautionaryDetails.required = selected === 'cautionary';
                                    cautionaryWarningGiven.required = selected === 'cautionary';
                                    cautionaryRights.required = selected === 'cautionary';
                                    cautionaryWarningAt.required = false;
                                    cautionaryWarningLanguage.required = false;
                                    cautionaryWarningBy.required = false;
                                    applyWarningRequirements();

                                    let selectedPersonStillValid = false;
                                    person.querySelectorAll('option[data-person-type]').forEach((option) => {
                                        const valid = !requiredPersonType || selected === 'additional' || option.dataset.personType === requiredPersonType;
                                        option.hidden = !valid;
                                        option.disabled = !valid;
                                        if (option.selected && valid) selectedPersonStillValid = true;
                                    });
                                    if (!selectedPersonStillValid) person.value = '';
                                    guidance.textContent = guidanceText[selected] ?? 'Select a statement category to filter the relevant person.';
                                };

                                const applyWarningRequirements = () => {
                                    const warningGiven = cautionaryWarningGiven.value === '1';
                                    cautionaryWarningAt.required = warningGiven;
                                    cautionaryWarningLanguage.required = warningGiven;
                                    cautionaryWarningBy.required = warningGiven;
                                };

                                category.addEventListener('change', applyCategory);
                                cautionaryWarningGiven.addEventListener('change', applyWarningRequirements);
                                applyCategory();
                            })();
                        </script>
                    </details>
                @endif

                <div class="space-y-4">
                    @forelse($statements as $statement)
                        <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div>
                                    <p class="font-bold text-[#10243A]">{{ $statement->reference_number }}</p>
                                    <p class="text-sm text-slate-500">{{ str($statement->category)->headline() }} · {{ str($statement->relation_type)->headline() }} · {{ str($statement->status)->headline() }}</p>
                                </div>
                                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold">{{ str($statement->confidentiality)->headline() }}</span>
                            </div>
                            <div class="mt-4 grid gap-3 text-sm md:grid-cols-2 xl:grid-cols-4">
                                <p><span class="text-slate-500">Person:</span> {{ $statement->person?->name ?? '—' }}</p>
                                <p><span class="text-slate-500">Officer:</span> {{ $statement->recording_officer_name }}</p>
                                <p><span class="text-slate-500">Station:</span> {{ $statement->policeStation?->name ?? '—' }}</p>
                                <p><span class="text-slate-500">Obtained:</span> {{ $statement->obtained_at->format('Y-m-d H:i') }}</p>
                                <p><span class="text-slate-500">Location:</span> {{ $statement->location }}</p>
                                <p><span class="text-slate-500">Language:</span> {{ $statement->language }}</p>
                                <p><span class="text-slate-500">Acknowledgement:</span> {{ str($statement->acknowledgement_status)->headline() }}</p>
                                <p><span class="text-slate-500">Signature:</span> {{ str($statement->signature_status)->headline() }}</p>
                            </div>
                            <details class="mt-4">
                                <summary class="cursor-pointer text-sm font-semibold text-[#10243A]">Statement content and procedure details</summary>
                                <div class="mt-3 whitespace-pre-wrap rounded-lg bg-slate-50 p-4 text-sm">{{ $statement->statement_text }}</div>
                                @if($statement->voluntary_procedure_details)<p class="mt-3 text-sm"><b>Voluntary procedure:</b> {{ $statement->voluntary_procedure_details }}</p>@endif
                                @if($statement->cautionary_procedure_details)<p class="mt-3 text-sm"><b>Cautionary procedure:</b> {{ $statement->cautionary_procedure_details }}</p>@endif
                                @if($statement->modification_reason)<p class="mt-3 text-sm"><b>Modification reason:</b> {{ $statement->modification_reason }}</p>@endif
                            </details>
                            <div class="mt-4 flex flex-wrap gap-3">
                                @if($statement->status === 'draft' && auth()->user()->hasPermission('statements.submit'))
                                    <form method="POST" action="{{ route('cid.statements.submit', $statement) }}">@csrf<button class="rounded-lg bg-emerald-700 px-4 py-2 text-xs font-semibold text-white">Submit statement</button></form>
                                @endif
                                @if($statement->original_document_path && auth()->user()->hasPermission('statements.download'))
                                    <a href="{{ route('cid.statements.download', $statement) }}" class="rounded-lg border border-[#10243A] px-4 py-2 text-xs font-semibold text-[#10243A]">Download preserved original</a>
                                @endif
                                @if($statement->status === 'submitted' && auth()->user()->hasPermission('statements.correct'))
                                    <details>
                                        <summary class="cursor-pointer rounded-lg border border-amber-400 px-4 py-2 text-xs font-semibold text-amber-800">Record correction / supplementary statement</summary>
                                        <form method="POST" action="{{ route('cid.statements.related.store', $statement) }}" enctype="multipart/form-data" class="mt-3 grid gap-3 md:grid-cols-2">
                                            @csrf
                                            <select name="relation_type" required class="rounded-lg border border-slate-300 px-3 py-2 text-sm"><option value="correction">Correction</option><option value="supplementary">Supplementary statement</option></select>
                                            <input name="modification_reason" required placeholder="Reason for correction / supplement" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                                            <input name="recording_officer_name" required placeholder="Recording officer" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                                            <select name="police_station_id" required class="rounded-lg border border-slate-300 px-3 py-2 text-sm"><option value="">Police station</option>@foreach($policeStations as $station)<option value="{{ $station->id }}">{{ $station->name }}</option>@endforeach</select>
                                            <input name="obtained_at" type="datetime-local" required class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                                            <input name="location" required placeholder="Where obtained" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                                            <input name="language" required placeholder="Language" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                                            <textarea name="statement_text" required rows="5" placeholder="Separate corrected / supplementary content" class="rounded-lg border border-slate-300 px-3 py-2 text-sm md:col-span-2"></textarea>
                                            <select name="acknowledgement_status" required class="rounded-lg border border-slate-300 px-3 py-2 text-sm"><option value="pending">Acknowledgement pending</option><option value="acknowledged">Acknowledged</option></select>
                                            <select name="signature_status" required class="rounded-lg border border-slate-300 px-3 py-2 text-sm"><option value="pending">Signature pending</option><option value="signed">Signed</option><option value="not_signed">Not signed</option><option value="mark">Mark</option></select>
                                            <select name="confidentiality" required class="rounded-lg border border-slate-300 px-3 py-2 text-sm"><option value="internal">Internal</option><option value="confidential">Confidential</option><option value="restricted">Restricted</option></select>
                                            <input name="original_document" type="file" accept=".pdf,.jpg,.jpeg,.png,.tiff,.doc,.docx" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                                            <button class="rounded-lg bg-amber-700 px-4 py-2 text-xs font-semibold text-white md:col-span-2">Save related statement draft</button>
                                        </form>
                                    </details>
                                @endif
                            </div>
                            @if($statement->parent)
                                <p class="mt-3 text-xs text-slate-500">Parent statement: {{ $statement->parent->reference_number }}</p>
                            @endif
                            @if($statement->relatedStatements->isNotEmpty())
                                <p class="mt-3 text-xs text-slate-500">Related records: {{ $statement->relatedStatements->pluck('reference_number')->implode(', ') }}</p>
                            @endif
                        </article>
                    @empty
                        <div class="rounded-xl border border-slate-200 bg-white p-8 text-center text-sm text-slate-500">No statements have been recorded for this case.</div>
                    @endforelse
                </div>
            @endif
        </section>
    @endif
</div>
@endsection
