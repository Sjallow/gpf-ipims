<?php

namespace Tests\Feature;

use App\Models\CaseSubmission;
use App\Models\OicDecision;
use App\Models\Permission;
use App\Models\PoliceCase;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OicCaseReviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_investigator_submits_immutable_case_file_and_oic_approval_routes_next_authority(): void
    {
        $investigator = $this->userWithPermissions([
            'cases.submit_oic',
        ], 'investigator');
        $oic = $this->userWithPermissions([
            'cases.oic_review',
            'cases.oic_decide',
            'cases.oic_forward',
        ], 'oic');
        $case = PoliceCase::create([
            'case_number' => 'GPF/TEST/'.uniqid(),
            'title' => 'OIC workflow case',
            'category' => 'Serious Crime',
            'investigating_officer' => $investigator->name,
            'summary' => 'Original case summary.',
            'status' => 'under_investigation',
            'workflow_status' => 'investigation_report_prepared',
            'report_prepared_at' => now(),
            'complaintant' => ['name' => 'Complainant One'],
            'suspect' => ['name' => 'Suspect One'],
        ]);

        $report = str_repeat('Completed investigation report. ', 20);
        $submit = $this->actingAs($investigator)->post(route('cid.cases.submit-oic', $case), [
            'investigation_report' => $report,
            'receiving_oic_id' => $oic->id,
            'submission_confirmed' => '1',
        ]);

        $submit->assertRedirect();
        $submission = CaseSubmission::firstOrFail();
        $this->assertSame('submitted', $submission->status);
        $this->assertSame(trim($report), $submission->investigation_report);
        $this->assertArrayHasKey('case_registration', $submission->case_file);
        $this->assertArrayHasKey('complaint', $submission->case_file);
        $this->assertArrayHasKey('suspect_information', $submission->case_file);
        $this->assertArrayHasKey('statements', $submission->case_file);
        $this->assertArrayHasKey('evidence_records', $submission->case_file);
        $this->assertArrayHasKey('investigation_diary', $submission->case_file);
        $this->assertArrayHasKey('investigation_report', $submission->case_file);
        $this->assertSame($oic->id, $submission->receiving_oic_id);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'submitted_oic',
            'module' => 'case_submissions',
            'auditable_id' => $submission->id,
        ]);
        $this->actingAs($investigator)->get(route('cid.submissions.case-file.pdf', $submission))->assertOk();
        $this->actingAs($investigator)->get(route('cid.cases.case-file.pdf', $case))->assertOk();

        $decision = $this->actingAs($oic)->post(route('cid.cases.oic-decision', $case), [
            'decision' => 'approve_forward',
            'comments' => 'The completed file is complete and approved for the applicable authority.',
            'next_authority' => 'cid_supervisory',
        ]);

        $decision->assertRedirect();
        $this->assertDatabaseHas('cases', [
            'id' => $case->id,
            'oic_status' => 'approved',
            'workflow_status' => 'awaiting_cid_supervisory_review',
            'cid_supervisory_status' => 'awaiting_review',
            'next_authority' => 'cid_supervisory',
            'status' => 'oic_approved_forwarded',
        ]);
        $this->assertDatabaseHas('oic_decisions', [
            'case_submission_id' => $submission->id,
            'case_id' => $case->id,
            'reviewing_officer_id' => $oic->id,
            'decision' => 'approve_forward',
            'next_authority' => 'cid_supervisory',
        ]);
        $this->assertSame(1, OicDecision::count());
    }

    private function userWithPermissions(array $slugs, string $roleSlug): User
    {
        $role = Role::create([
            'name' => $roleSlug,
            'slug' => $roleSlug === 'oic' ? 'oic' : $roleSlug.'_'.$this->random(),
            'description' => 'Test role.',
        ]);
        foreach ($slugs as $slug) {
            $permission = Permission::firstOrCreate([
                'slug' => $slug,
            ], [
                'name' => $slug,
                'module' => 'cid',
            ]);
            $role->permissions()->attach($permission);
        }
        $user = User::factory()->create();
        $user->roles()->attach($role);

        return $user;
    }

    private function random(): string
    {
        return substr(str_replace('.', '', uniqid('', true)), -8);
    }
}
