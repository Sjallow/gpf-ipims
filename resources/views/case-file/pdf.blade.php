<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>GPF-IPIMS Case File - {{ $case->case_number }}</title>
    <style>
        @page { margin: 55px 45px 55px 45px; }
        body { font-family: DejaVu Sans, sans-serif; color: #10243A; font-size: 10px; line-height: 1.45; }
        .header { text-align: center; border-bottom: 3px solid #10243A; padding-bottom: 8px; margin-bottom: 12px; }
        .force { font-size: 16px; font-weight: bold; letter-spacing: 1px; }
        .system { font-size: 12px; font-weight: bold; color: #334155; }
        .confidential { color: #991B1B; font-weight: bold; text-align: right; font-size: 9px; }
        h1 { font-size: 19px; margin: 8px 0; }
        h2 { font-size: 13px; margin-top: 20px; border-bottom: 1px solid #94A3B8; padding-bottom: 4px; }
        h3 { font-size: 11px; margin-top: 12px; }
        .meta { color: #475569; font-size: 9px; }
        .box { border: 1px solid #CBD5E1; padding: 7px; margin-bottom: 7px; }
        .label { color: #64748B; font-weight: bold; }
        .page-break { page-break-before: always; }
        table { width: 100%; border-collapse: collapse; margin-top: 6px; }
        td, th { border: 1px solid #CBD5E1; padding: 5px; vertical-align: top; }
        th { background: #E2E8F0; font-weight: bold; }
        pre { white-space: pre-wrap; word-break: break-word; font-family: DejaVu Sans, sans-serif; font-size: 9px; }
        .footer { position: fixed; bottom: -35px; left: 0; right: 0; color: #64748B; font-size: 8px; border-top: 1px solid #CBD5E1; padding-top: 4px; }
        .footer .page-number { float: right; }
    </style>
</head>
<body>
    <div class="footer">GPF-IPIMS · Confidential police investigation case file · Compilation {{ now()->format('Y-m-d H:i') }} <span class="page-number">Page <span class="pagenum"></span></span></div>
    <script type="text/php">
        if (isset($pdf)) {
            $font = $fontMetrics->getFont("DejaVu Sans");
            $pdf->page_text(520, 815, "Page {PAGE_NUM} of {PAGE_COUNT}", $font, 8, array(100, 116, 139));
        }
    </script>

    <div class="header">
        <div class="force">THE GAMBIA POLICE FORCE</div>
        <div class="system">GPF-IPIMS · CID & Investigations Case File</div>
        <div class="confidential">CONFIDENTIAL — AUTHORIZED POLICE USE ONLY</div>
    </div>
    <h1>Investigation Case File</h1>
    <p class="meta">Case reference: <b>{{ $case->case_number }}</b> · Compilation date: {{ now()->format('Y-m-d H:i') }} · GPF-IPIMS identification: {{ $case->id }}</p>
    <p class="meta">Case-file SHA-256: <b>{{ $caseFileHash }}</b></p>
    <div class="box">
        <p><span class="label">Case title:</span> {{ $case->title }}</p>
        <p><span class="label">Category:</span> {{ $case->category }}</p>
        <p><span class="label">Reported:</span> {{ optional($case->date_reported)->format('Y-m-d') ?? '—' }}</p>
        <p><span class="label">Investigating officer:</span> {{ $case->assigned_investigator ?? $case->investigating_officer }}</p>
        <p><span class="label">Administrative status:</span> {{ $case->administrative_status ? str($case->administrative_status)->headline() : 'Historical record — not reconciled' }}</p>
        <p><span class="label">Investigation workflow:</span> {{ str($case->workflow_status)->headline() }}</p>
        <p><span class="label">Supervisory approval:</span> {{ str($case->supervisor_status)->headline() }}</p>
        <p><span class="label">OIC status:</span> {{ str($case->oic_status)->headline() }}</p>
        <p><span class="label">Final disposition:</span> {{ $case->final_disposition ? str($case->final_disposition)->headline() : 'Not recorded' }}</p>
        <p><span class="label">Confidentiality classification:</span> {{ $case->confidentiality ? str($case->confidentiality)->headline() : 'Historical record — not classified' }}</p>
    </div>

    <h2>1. Case Particulars and Complaint</h2>
    <table>
        <tr><th>Field</th><th>Information</th></tr>
        <tr><td>Case reference</td><td>{{ $case->case_number }}</td></tr>
        <tr><td>Title / category</td><td>{{ $case->title }} / {{ $case->category }}</td></tr>
        <tr><td>Region / station</td><td>{{ $case->region?->name ?? '—' }} / {{ $case->policeStation?->name ?? '—' }}</td></tr>
        <tr><td>Incident location</td><td>{{ $case->incident_location ?? '—' }}</td></tr>
        <tr><td>Reporting officer</td><td>{{ $case->reporting_officer ?? '—' }}</td></tr>
        <tr><td>Initial statement</td><td>{{ $case->initial_statement ?? '—' }}</td></tr>
        <tr><td>Complainant</td><td>{{ $case->complaintant['name'] ?? '—' }} · {{ $case->complaintant['contact'] ?? '' }} · {{ $case->complaintant['address'] ?? '' }}</td></tr>
        <tr><td>Victim</td><td>{{ $case->victim['name'] ?? '—' }} · {{ $case->victim['contact'] ?? '' }} · {{ $case->victim['address'] ?? '' }}</td></tr>
    </table>

    <h2>2. Suspect and Case Persons</h2>
    <p><span class="label">Suspect:</span> {{ $case->suspect['name'] ?? '—' }} · {{ $case->suspect['contact'] ?? '' }} · {{ $case->suspect['address'] ?? '' }}</p>
    @forelse($case->persons()->get() as $person)
        <div class="box"><b>{{ str($person->person_type)->headline() }}:</b> {{ $person->name }} · {{ $person->contact ?? '' }} · {{ $person->address ?? '' }} · Identification: {{ $person->identification ?? '—' }}</div>
    @empty
        <p>No normalized case persons recorded.</p>
    @endforelse

    <h2>3. Statements</h2>
    @forelse($caseFile['statements'] ?? [] as $statement)
        <div class="box">
            <p><span class="label">Reference:</span> {{ $statement['reference_number'] ?? '—' }} · <span class="label">Category:</span> {{ str($statement['category'] ?? '')->headline() }} · <span class="label">Status:</span> {{ str($statement['status'] ?? '')->headline() }}</p>
            <p><span class="label">Person:</span> {{ $statement['person']['name'] ?? '—' }} · <span class="label">Obtained:</span> {{ $statement['obtained_at'] ?? '—' }} · <span class="label">Location:</span> {{ $statement['location'] ?? '—' }}</p>
            <p><span class="label">Officer:</span> {{ $statement['recording_officer_name'] ?? '—' }} · <span class="label">Language:</span> {{ $statement['language'] ?? '—' }} · <span class="label">Document:</span> {{ $statement['original_document_name'] ?? 'No preserved original' }} · <span class="label">Document SHA-256:</span> {{ $statement['original_document_hash'] ?? '—' }}</p>
            <pre>{{ $statement['statement_text'] ?? '' }}</pre>
        </div>
    @empty
        <p>No statements recorded.</p>
    @endforelse

    <h2>4. Evidence Register</h2>
    <table>
        <tr><th>Exhibit</th><th>Item</th><th>Type</th><th>Collected</th><th>Location</th><th>Storage</th></tr>
        @forelse($caseFile['evidence_records'] ?? [] as $evidence)
            <tr><td>{{ $evidence['exhibit_number'] ?? '—' }}</td><td>{{ $evidence['name'] ?? '—' }}</td><td>{{ $evidence['evidence_type'] ?? '—' }}</td><td>{{ $evidence['collected_at'] ?? '—' }}</td><td>{{ $evidence['collection_location'] ?? '—' }}</td><td>{{ $evidence['storage_location'] ?? '—' }}</td></tr>
        @empty
            <tr><td colspan="6">No evidence records.</td></tr>
        @endforelse
    </table>

    <h2>5. Investigation Diary</h2>
    <table>
        <tr><th>Date/time</th><th>Activity</th><th>Officer</th><th>Details</th></tr>
        @forelse($caseFile['investigation_diary'] ?? [] as $entry)
            <tr><td>{{ $entry['activity_at'] ?? '—' }}</td><td>{{ $entry['activity_type'] ?? '—' }}</td><td>{{ $entry['officer'] ?? '—' }}</td><td>{{ $entry['details'] ?? '' }}</td></tr>
        @empty
            <tr><td colspan="4">No diary entries.</td></tr>
        @endforelse
    </table>

    <h2>6. Investigation Activities</h2>
    @forelse($caseFile['investigation_activities'] ?? [] as $activity)
        <div class="box"><b>{{ $activity['status'] ?? '—' }}</b> · {{ $activity['officer'] ?? '—' }} · {{ $activity['summary'] ?? '' }}</div>
    @empty
        <p>No investigation activities.</p>
    @endforelse

    <h2>7. Investigation Findings</h2>
    <pre>{{ $caseFile['investigation_findings'] ?? 'No findings recorded.' }}</pre>

    <h2>8. Final Investigation Report</h2>
    <pre>{{ $caseFile['investigation_report'] ?? 'No final report prepared.' }}</pre>
</body>
</html>
