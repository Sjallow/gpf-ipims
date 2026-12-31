<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Certificate of Character</title>
    <style>
        @page { size: A4; margin: 12mm; }
        * { box-sizing: border-box; }
        body { margin: 0; background: #fff; color: #111; font-family: Arial, Helvetica, sans-serif; }
        .actions { position: fixed; right: 20px; top: 20px; z-index: 10; display: flex; gap: 8px; }
        .action-button {
            padding: 10px 16px;
            border: 1px solid #10243a;
            border-radius: 4px;
            background: #10243a;
            color: #fff;
            font: 700 12px Arial, Helvetica, sans-serif;
            text-decoration: none;
            cursor: pointer;
        }
        .action-button.secondary { background: #fff; color: #10243a; }
        .certificate {
            width: 186mm;
            min-height: 273mm;
            margin: 0 auto;
            border: 2px solid #111;
            padding: 8mm;
            position: relative;
            background:
                linear-gradient(rgba(255,255,255,.88), rgba(255,255,255,.88)),
                url('{{ asset('images/gpf-logo.webp') }}') center 46mm / 92mm no-repeat;
        }
        .restricted { text-align: center; font-size: 18pt; font-weight: 700; letter-spacing: 1px; }
        .authority { display: grid; grid-template-columns: 28mm 1fr; align-items: center; margin-top: 8mm; }
        .authority img { width: 24mm; height: 24mm; object-fit: contain; }
        .force-name { text-align: center; font-size: 18pt; font-weight: 700; }
        .office-address { margin-left: auto; width: 58mm; font-size: 9pt; font-weight: 700; line-height: 1.35; text-align: left; }
        .date { margin-top: 18mm; font-size: 12pt; }
        .title { text-align: center; margin: 18mm 0 10mm; font-size: 15pt; font-weight: 700; text-transform: uppercase; }
        .text { width: 142mm; margin: 0 auto; font-family: Georgia, serif; font-size: 12pt; line-height: 1.55; text-align: justify; }
        .text strong { text-transform: uppercase; }
        .name { text-align: center; font-size: 14pt; margin: 8mm 0; }
        .signatory { position: absolute; bottom: 22mm; left: 0; right: 0; text-align: center; font-size: 11pt; font-weight: 700; }
        .signatory::before { content: ''; display: block; width: 52mm; border-top: 1px solid #111; margin: 0 auto 2mm; }
        .reference { position: absolute; bottom: 7mm; left: 8mm; font-size: 8pt; }
        @media print {
            @page { size: A4; margin: 12mm; }
            html, body { width: 210mm; }
            .actions { display: none !important; }
            .certificate { width: 186mm; min-height: 273mm; margin: 0; }
        }
    </style>
</head>
<body>
@if(! ($downloadMode ?? false))
<div class="actions">
    <button type="button" class="action-button secondary" onclick="window.print()">Print</button>
    <a class="action-button" href="{{ route('criminal-records.certificate.download', $application) }}">Download</a>
</div>
@endif
<div class="certificate">
    <div class="restricted">RESTRICTED</div>

    <div class="authority">
        <img src="{{ asset('images/gpf-logo.webp') }}" alt="Gambia Police Force crest">
        <div>
            <div class="force-name">THE GAMBIA POLICE FORCE</div>
            <div class="office-address">
                SCIENTIFIC SUPPORT UNIT<br>
                CRIMINAL RECORDS OFFICE<br>
                POLICE HEADQUARTERS<br>
                BANJUL, THE GAMBIA
            </div>
        </div>
    </div>

    <div class="date">DATE: {{ $application->issued_at?->format('jS F Y') ?? now()->format('jS F Y') }}</div>
    <div class="title">CERTIFICATE OF CHARACTER: <strong>{{ strtoupper($application->nationality) }} CITIZEN</strong></div>

    <div class="text">
        <p>I hereby certify that a thorough search has been made at the Criminal Records Office Police Headquarters, Banjul, The Republic of The Gambia and I confirm that the name of</p>
        <div class="name"><strong>{{ $application->full_name }}</strong></div>
        @if($application->date_of_birth)
            <p>Date of Birth: <strong>{{ $application->date_of_birth->format('jS F Y') }}</strong>. @if($application->place_of_birth)Place of Birth: <strong>{{ $application->place_of_birth }}</strong>.@endif</p>
        @endif
        <p>The Gambia has never been convicted for felony or misdemeanor in any court of law in this country.</p>
        @if($application->purpose)
            <p>Purpose: {{ $application->purpose }}.</p>
        @endif
    </div>

    <div class="signatory">INSPECTOR GENERAL OF POLICE</div>
    <div class="reference">Reference: {{ $application->reference_number }}</div>
</div>
</body>
</html>
