<?php

namespace App\Http\Controllers;

use App\Models\CasePerson;
use App\Models\PoliceCase;
use App\Models\Statement;
use App\Services\AuditService;
use App\Services\StatementReferenceGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class StatementController extends Controller
{
    public function storePerson(
        Request $request,
        PoliceCase $case,
        AuditService $audit,
    ): RedirectResponse {
        abort_unless($request->user()->hasPermission('statements.create'), 403);

        $validated = $request->validate([
            'person_type' => ['required', 'in:complainant,witness,suspect,victim'],
            'name' => ['required', 'string', 'max:255'],
            'contact' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'identification' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $person = CasePerson::create([
            ...$validated,
            'case_id' => $case->id,
            'created_by' => $request->user()->id,
        ]);

        $audit->log('created', 'case_persons', $person, [], $person->getAttributes());

        return redirect()->route('cid.cases.show', ['case' => $case, 'tab' => 'statements'])
            ->with('statement_action', 'Case person added for statement recording.');
    }

    public function store(
        Request $request,
        PoliceCase $case,
        StatementReferenceGenerator $references,
        AuditService $audit,
    ): RedirectResponse {
        abort_unless($request->user()->hasPermission('statements.create'), 403);

        $validated = $this->validateStatement($request, $case);
        if (in_array($validated['confidentiality'], ['confidential', 'restricted'], true)) {
            abort_unless($request->user()->hasPermission('statements.confidential'), 403);
        }
        $reference = $references->generate($validated['category']);

        $statement = DB::transaction(function () use ($validated, $case, $request, $reference): Statement {
            return Statement::create([
                ...$validated,
                'case_id' => $case->id,
                'reference_number' => $reference,
                'relation_type' => 'original',
                'version_number' => 1,
                'status' => 'draft',
                'created_by' => $request->user()->id,
                'original_document_disk' => 'local',
            ]);
        });

        $this->storeOriginalDocument($request, $statement);
        $audit->log('created', 'statements', $statement, [], [
            'reference_number' => $statement->reference_number,
            'case_id' => $statement->case_id,
            'category' => $statement->category,
            'person_id' => $statement->person_id,
            'status' => $statement->status,
        ]);

        return redirect()->route('cid.cases.show', ['case' => $case, 'tab' => 'statements'])
            ->with('statement_action', "Statement {$statement->reference_number} saved as draft.");
    }

    public function storeRelated(
        Request $request,
        Statement $statement,
        StatementReferenceGenerator $references,
        AuditService $audit,
    ): RedirectResponse {
        abort_unless($request->user()->hasPermission('statements.correct'), 403);
        abort_unless($statement->status === 'submitted', 422, 'Only submitted statements can have corrections or supplementary records.');

        $validated = $request->validate([
            'relation_type' => ['required', 'in:correction,supplementary'],
            'modification_reason' => ['required', 'string', 'min:10', 'max:3000'],
            'statement_text' => ['required', 'string', 'min:10', 'max:100000'],
            'recording_officer_id' => ['nullable', 'integer', Rule::exists('users', 'id')],
            'recording_officer_name' => ['required', 'string', 'max:255'],
            'police_station_id' => ['required', 'integer', Rule::exists('police_stations', 'id')],
            'obtained_at' => ['required', 'date'],
            'location' => ['required', 'string', 'max:255'],
            'language' => ['required', 'string', 'max:100'],
            'interpreter_name' => ['nullable', 'string', 'max:255'],
            'interpreter_contact' => ['nullable', 'string', 'max:255'],
            'interpreter_details' => ['nullable', 'string', 'max:2000'],
            'acknowledgement_status' => ['required', 'in:pending,acknowledged,not_acknowledged'],
            'signature_status' => ['required', 'in:pending,signed,not_signed,mark'],
            'signed_at' => ['nullable', 'date'],
            'signed_by' => ['nullable', 'string', 'max:255'],
            'confidentiality' => ['required', 'in:internal,confidential,restricted'],
            'original_document' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,tiff,doc,docx', 'max:20480'],
        ]);
        if (in_array($validated['confidentiality'], ['confidential', 'restricted'], true)) {
            abort_unless($request->user()->hasPermission('statements.confidential'), 403);
        }

        $category = $validated['relation_type'] === 'correction' ? 'additional' : 'supplementary';
        $reference = $references->generate($category);
        $related = DB::transaction(function () use ($validated, $statement, $request, $reference, $category): Statement {
            return Statement::create([
                ...$validated,
                'case_id' => $statement->case_id,
                'reference_number' => $reference,
                'category' => $category,
                'relation_type' => $validated['relation_type'],
                'parent_statement_id' => $statement->id,
                'version_number' => $statement->version_number + 1,
                'person_id' => $statement->person_id,
                'status' => 'draft',
                'created_by' => $request->user()->id,
                'original_document_disk' => 'local',
            ]);
        });

        $this->storeOriginalDocument($request, $related);
        $audit->log('modified', 'statements', $related, [
            'parent_statement_id' => $statement->id,
            'parent_reference' => $statement->reference_number,
        ], [
            'reference_number' => $related->reference_number,
            'relation_type' => $related->relation_type,
            'modification_reason' => $related->modification_reason,
            'status' => $related->status,
        ], $related->modification_reason);

        return redirect()->route('cid.cases.show', ['case' => $statement->case_id, 'tab' => 'statements'])
            ->with('statement_action', "Related statement {$related->reference_number} saved as draft.");
    }

    public function submit(
        Request $request,
        Statement $statement,
        AuditService $audit,
    ): RedirectResponse {
        abort_unless($request->user()->hasPermission('statements.submit'), 403);
        abort_unless($statement->status === 'draft', 422, 'Only draft statements can be submitted.');

        $statement->update([
            'status' => 'submitted',
            'submitted_by' => $request->user()->id,
            'submitted_at' => now(),
        ]);
        $audit->log('submitted', 'statements', $statement, ['status' => 'draft'], [
            'status' => 'submitted',
            'reference_number' => $statement->reference_number,
            'submitted_by' => $request->user()->id,
        ]);

        return redirect()->route('cid.cases.show', ['case' => $statement->case_id, 'tab' => 'statements'])
            ->with('statement_action', "Statement {$statement->reference_number} submitted.");
    }

    public function download(
        Request $request,
        Statement $statement,
        AuditService $audit,
    ): StreamedResponse {
        abort_unless($request->user()->hasPermission('statements.view'), 403);
        abort_unless($request->user()->hasPermission('statements.download'), 403);
        if (in_array($statement->confidentiality, ['confidential', 'restricted'], true)) {
            abort_unless($request->user()->hasPermission('statements.confidential'), 403);
        }
        abort_unless($statement->original_document_path, 404, 'No original document is preserved for this statement.');

        $audit->log('downloaded', 'statements', $statement, [], [
            'reference_number' => $statement->reference_number,
            'original_document_name' => $statement->original_document_name,
        ]);

        return Storage::disk($statement->original_document_disk)->download(
            $statement->original_document_path,
            $statement->original_document_name,
            ['Content-Type' => $statement->original_document_mime ?: 'application/octet-stream'],
        );
    }

    private function validateStatement(Request $request, PoliceCase $case): array
    {
        return $request->validate([
            'category' => ['required', 'in:complainant,witness,voluntary,cautionary,additional'],
            'person_id' => ['required', 'integer', Rule::exists('case_persons', 'id')->where('case_id', $case->id)],
            'recording_officer_id' => ['nullable', 'integer', Rule::exists('users', 'id')],
            'recording_officer_name' => ['required', 'string', 'max:255'],
            'police_station_id' => ['required', 'integer', Rule::exists('police_stations', 'id')],
            'obtained_at' => ['required', 'date'],
            'location' => ['required', 'string', 'max:255'],
            'language' => ['required', 'string', 'max:100'],
            'interpreter_name' => ['nullable', 'string', 'max:255'],
            'interpreter_contact' => ['nullable', 'string', 'max:255'],
            'interpreter_details' => ['nullable', 'string', 'max:2000'],
            'statement_text' => ['required', 'string', 'min:10', 'max:100000'],
            'voluntary_procedure_details' => ['exclude_unless:category,voluntary', 'required_if:category,voluntary', 'nullable', 'string', 'max:5000'],
            'voluntary_consent_confirmed' => ['exclude_unless:category,voluntary', 'required_if:category,voluntary', 'nullable', 'boolean'],
            'cautionary_procedure_details' => ['exclude_unless:category,cautionary', 'required_if:category,cautionary', 'nullable', 'string', 'max:5000'],
            'cautionary_warning_given' => ['exclude_unless:category,cautionary', 'required_if:category,cautionary', 'nullable', 'boolean'],
            'cautionary_warning_at' => ['exclude_unless:category,cautionary', 'required_if:cautionary_warning_given,1', 'nullable', 'date'],
            'cautionary_warning_language' => ['exclude_unless:category,cautionary', 'required_if:cautionary_warning_given,1', 'nullable', 'string', 'max:100'],
            'cautionary_warning_by' => ['exclude_unless:category,cautionary', 'required_if:cautionary_warning_given,1', 'nullable', 'string', 'max:255'],
            'cautionary_rights_explanation' => ['exclude_unless:category,cautionary', 'required_if:category,cautionary', 'nullable', 'string', 'max:5000'],
            'acknowledgement_status' => ['required', 'in:pending,acknowledged,not_acknowledged'],
            'signature_status' => ['required', 'in:pending,signed,not_signed,mark'],
            'signed_at' => ['nullable', 'date'],
            'signed_by' => ['nullable', 'string', 'max:255'],
            'confidentiality' => ['required', 'in:internal,confidential,restricted'],
            'original_document' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,tiff,doc,docx', 'max:20480'],
        ]);
    }

    private function storeOriginalDocument(Request $request, Statement $statement): void
    {
        $file = $request->file('original_document');
        if (! $file) {
            return;
        }

        $path = $file->store("statement-documents/{$statement->case_id}/{$statement->id}", 'local');
        $statement->update([
            'original_document_path' => $path,
            'original_document_name' => $file->getClientOriginalName(),
            'original_document_mime' => $file->getMimeType(),
            'original_document_size' => $file->getSize(),
            'original_document_hash' => hash_file('sha256', $file->getRealPath()),
        ]);
    }
}
