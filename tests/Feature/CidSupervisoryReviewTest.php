<?php

namespace Tests\Feature;

use App\Models\CaseSubmission;
use App\Models\CidSupervisoryAssignment;
use App\Models\CidSupervisoryReview;
use App\Models\Permission;
use App\Models\PoliceCase;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CidSupervisoryReviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_complete_official_cid_case_file_chain_and_sequential_returns(): void
    {
        $registering = $this->officer('registering_officer');
        $inCharge = $this->officer('in_charge');
        $second = $this->officer('second_in_command');
        $oc = $this->officer('o_c');
        $cmc = $this->officer('cmc');
        $case = $this->case($registering);

        $this->actingAs($registering)->post(route('cid.supervisory-review.submit', $case), [
            'receiving_authority_id' => $inCharge->id,
            'submission_confirmed' => '1',
        ])->assertRedirect();
        $this->assertDatabaseHas('cases', ['id' => $case->id, 'cid_official_stage' => 'in_charge', 'cid_official_status' => 'awaiting_review', 'cid_official_current_authority_id' => $inCharge->id]);
        $this->actingAs($registering)->post(route('cid.supervisory-review.submit', $case), [
            'receiving_authority_id' => $inCharge->id,
            'submission_confirmed' => '1',
        ])->assertUnprocessable();

        $this->start($case, $inCharge);
        $this->forward($case, $inCharge, $second, 'second_in_command');
        $this->start($case, $second);
        $this->forward($case, $second, $oc, 'o_c');

        $this->start($case, $oc);
        $this->return($case, $oc, $second, 'second_in_command', 'O/C return requires correction.');
        $this->start($case, $second);
        $this->return($case, $second, $inCharge, 'in_charge', 'Second-in-Command return requires correction.');
        $this->start($case, $inCharge);
        $this->return($case, $inCharge, $registering, 'registering_officer', 'In-Charge return requires correction.');
        $this->assertDatabaseHas('cases', ['id' => $case->id, 'cid_official_stage' => 'registering_officer', 'cid_official_status' => 'awaiting_resubmission', 'cid_official_current_authority_id' => $registering->id]);

        $this->actingAs($registering)->post(route('cid.supervisory-review.submit', $case), [
            'receiving_authority_id' => $inCharge->id,
            'submission_confirmed' => '1',
        ])->assertRedirect();
        $this->start($case, $inCharge);
        $this->forward($case, $inCharge, $second, 'second_in_command');
        $this->start($case, $second);
        $this->forward($case, $second, $oc, 'o_c');
        $this->start($case, $oc);
        $this->forward($case, $oc, $cmc, 'cmc');

        $this->start($case, $cmc);
        $this->return($case, $cmc, $oc, 'o_c', 'CMC return requires correction.');
        $this->start($case, $oc);
        $this->return($case, $oc, $second, 'second_in_command', 'O/C return requires correction.');
        $this->start($case, $second);
        $this->return($case, $second, $inCharge, 'in_charge', 'Second-in-Command return requires correction.');
        $this->start($case, $inCharge);
        $this->return($case, $inCharge, $registering, 'registering_officer', 'In-Charge return requires correction.');
        $this->actingAs($registering)->post(route('cid.supervisory-review.submit', $case), [
            'receiving_authority_id' => $inCharge->id,
            'submission_confirmed' => '1',
        ])->assertRedirect();
        $this->start($case, $inCharge);
        $this->forward($case, $inCharge, $second, 'second_in_command');
        $this->start($case, $second);
        $this->forward($case, $second, $oc, 'o_c');
        $this->start($case, $oc);
        $this->forward($case, $oc, $cmc, 'cmc');
        $this->start($case, $cmc);
        $this->forwardAuthority($case, $cmc, 'aig_of_crime');

        $this->assertDatabaseHas('cases', ['id' => $case->id, 'cid_official_stage' => 'aig_of_crime', 'cid_official_status' => 'completed', 'cid_official_outcome' => 'aig_of_crime']);
        $this->assertGreaterThanOrEqual(15, CidSupervisoryReview::where('case_id', $case->id)->where('workflow_type', 'official')->count());
        $this->assertSame(3, CaseSubmission::where('case_id', $case->id)->where('workflow_type', 'official')->count());
        $this->assertDatabaseHas('cid_supervisory_reviews', [
            'case_id' => $case->id,
            'workflow_type' => 'official',
            'action_type' => 'returned',
            'previous_workflow_stage' => 'cmc',
            'new_workflow_stage' => 'o_c',
            'review_decision' => 'return',
            'comments' => 'The file requires correction and is returned.',
            'reason_for_return' => 'CMC return requires correction.',
        ]);
        $this->assertSame(1, CidSupervisoryReview::where('case_id', $case->id)
            ->where('workflow_type', 'official')
            ->where('action_type', 'returned')
            ->where('previous_workflow_stage', 'cmc')
            ->where('new_workflow_stage', 'o_c')
            ->count());
        $this->assertSame(2, CidSupervisoryReview::where('case_id', $case->id)
            ->where('workflow_type', 'official')
            ->where('action_type', 'returned')
            ->where('previous_workflow_stage', 'o_c')
            ->where('new_workflow_stage', 'second_in_command')
            ->count());
    }

    public function test_oc_can_forward_to_prosecutions_and_bypass_is_forbidden(): void
    {
        $registering = $this->officer('registering_officer');
        $inCharge = $this->officer('in_charge');
        $second = $this->officer('second_in_command');
        $oc = $this->officer('o_c');
        $case = $this->case($registering);
        $this->actingAs($registering)->post(route('cid.supervisory-review.submit', $case), [
            'receiving_authority_id' => $inCharge->id,
            'submission_confirmed' => '1',
        ]);
        $this->start($case, $inCharge);
        $this->forward($case, $inCharge, $second, 'second_in_command');
        $this->start($case, $second);
        $this->forward($case, $second, $oc, 'o_c');
        $this->start($case, $oc);
        $this->forwardAuthority($case, $oc, 'prosecutions');
        $this->assertDatabaseHas('cases', ['id' => $case->id, 'cid_official_stage' => 'prosecutions', 'cid_official_status' => 'completed']);

        $secondCase = $this->case($registering);
        $this->actingAs($registering)->post(route('cid.supervisory-review.submit', $secondCase), [
            'receiving_authority_id' => $inCharge->id,
            'submission_confirmed' => '1',
        ]);
        $this->start($secondCase, $inCharge);
        $this->forward($secondCase, $inCharge, $second, 'second_in_command');
        $this->actingAs($second)->post(route('cid.supervisory-review.start', $secondCase))->assertRedirect();
        $this->actingAs($oc)->post(route('cid.supervisory-review.start', $secondCase))->assertForbidden();
    }

    public function test_admin_and_superadmin_do_not_receive_operational_authority_automatically(): void
    {
        $admin = User::factory()->create();
        $superadmin = User::factory()->create();
        foreach ([$admin, $superadmin] as $user) {
            $role = Role::create(['name' => 'Test System Role '.uniqid(), 'slug' => 'system_test_'.uniqid(), 'description' => 'Test role.']);
            $user->roles()->attach($role);
        }
        $case = $this->case($admin);
        $this->actingAs($admin)->post(route('cid.supervisory-review.submit', $case), [
            'receiving_authority_id' => $superadmin->id,
            'submission_confirmed' => '1',
        ])->assertForbidden();
    }

    public function test_authority_cannot_view_case_outside_current_stage(): void
    {
        $registering = $this->officer('registering_officer');
        $inCharge = $this->officer('in_charge');
        $second = $this->officer('second_in_command');
        $oc = $this->officer('o_c');
        $case = $this->case($registering);
        $this->actingAs($registering)->post(route('cid.supervisory-review.submit', $case), [
            'receiving_authority_id' => $inCharge->id,
            'submission_confirmed' => '1',
        ]);
        $this->start($case, $inCharge);
        $this->forward($case, $inCharge, $second, 'second_in_command');
        $this->actingAs($second)->get(route('cid.supervisory-review.show', $case))->assertOk();
        $this->actingAs($oc)->get(route('cid.supervisory-review.show', $case))->assertForbidden();
        $this->actingAs($oc)->get(route('cid.supervisory-review.dashboard'))->assertOk();
    }

    public function test_each_stage_and_historical_access_is_stage_restricted(): void
    {
        $registering = $this->officer('registering_officer');
        $inCharge = $this->officer('in_charge');
        $second = $this->officer('second_in_command');
        $oc = $this->officer('o_c');
        $cmc = $this->officer('cmc');

        $initial = $this->case($registering);
        $this->actingAs($registering)->get(route('cid.supervisory-review.show', $initial))->assertOk();

        foreach ([['in_charge', $inCharge], ['second_in_command', $second], ['o_c', $oc], ['cmc', $cmc]] as [$stage, $authority]) {
            $case = $this->case($registering);
            $case->update([
                'cid_official_stage' => $stage,
                'cid_official_status' => 'awaiting_review',
                'cid_official_current_authority_id' => $authority->id,
            ]);
            $this->actingAs($authority)->get(route('cid.supervisory-review.show', $case))->assertOk();
        }

        $returned = $this->case($registering);
        $returned->update([
            'cid_official_stage' => 'in_charge',
            'cid_official_status' => 'returned_to_office',
            'cid_official_current_authority_id' => $inCharge->id,
        ]);
        $this->actingAs($inCharge)->get(route('cid.supervisory-review.show', $returned))->assertOk();
        $this->actingAs($oc)->get(route('cid.supervisory-review.show', $returned))->assertForbidden();

        $historical = $this->case($registering);
        $historical->update([
            'cid_official_stage' => 'aig_of_crime',
            'cid_official_status' => 'completed',
            'cid_official_outcome' => 'aig_of_crime',
        ]);
        CidSupervisoryReview::create([
            'case_id' => $historical->id,
            'case_submission_id' => $this->submission($historical, $registering, $inCharge)->id,
            'workflow_type' => 'official',
            'action_type' => 'forwarded',
            'workflow_stage' => 'cmc',
            'previous_workflow_stage' => 'cmc',
            'new_workflow_stage' => 'aig_of_crime',
            'reviewing_officer_id' => $cmc->id,
            'reviewing_designation' => 'cmc',
            'status' => 'completed',
            'decision' => 'forward',
            'review_decision' => 'forward',
            'comments' => 'Historical review comments remain available.',
            'reviewed_at' => now(),
            'action_at' => now(),
        ]);
        $this->actingAs($cmc)->get(route('cid.supervisory-review.show', $historical))
            ->assertOk()
            ->assertSee('Historical review comments remain available.');
    }

    public function test_dashboard_counts_and_filters_remain_stage_restricted(): void
    {
        $registering = $this->officer('registering_officer');
        $inCharge = $this->officer('in_charge');
        $oc = $this->officer('o_c');
        $awaiting = $this->case($registering);
        $awaiting->update([
            'cid_official_stage' => 'in_charge',
            'cid_official_status' => 'awaiting_review',
            'cid_official_current_authority_id' => $inCharge->id,
        ]);
        $returned = $this->case($registering);
        $returned->update([
            'cid_official_stage' => 'in_charge',
            'cid_official_status' => 'returned_to_office',
            'cid_official_current_authority_id' => $inCharge->id,
        ]);
        $forwarded = $this->case($registering);
        $forwarded->update([
            'cid_official_stage' => 'o_c',
            'cid_official_status' => 'awaiting_review',
            'cid_official_current_authority_id' => $oc->id,
        ]);
        CidSupervisoryReview::create([
            'case_id' => $forwarded->id,
            'case_submission_id' => $this->submission($forwarded, $registering, $inCharge)->id,
            'workflow_type' => 'official',
            'action_type' => 'forwarded',
            'workflow_stage' => 'in_charge',
            'previous_workflow_stage' => 'in_charge',
            'new_workflow_stage' => 'second_in_command',
            'reviewing_officer_id' => $inCharge->id,
            'reviewing_designation' => 'in_charge',
            'status' => 'forwarded',
            'decision' => 'forward',
            'review_decision' => 'forward',
            'comments' => 'Forwarded by In-Charge.',
            'reviewed_at' => now(),
            'action_at' => now(),
        ]);
        $otherActive = $this->case($registering);
        $otherActive->update([
            'cid_official_stage' => 'o_c',
            'cid_official_status' => 'awaiting_review',
            'cid_official_current_authority_id' => $oc->id,
        ]);

        $dashboard = $this->actingAs($inCharge)->get(route('cid.supervisory-review.dashboard'));
        $dashboard->assertOk()->assertViewHas('summary', fn ($summary): bool => $summary['awaiting'] === 1
            && $summary['returned'] === 1
            && $summary['forwarded'] === 1);
        $dashboard->assertSee($awaiting->case_number)
            ->assertSee($returned->case_number)
            ->assertSee($forwarded->case_number)
            ->assertDontSee($otherActive->case_number);

        $filtered = $this->actingAs($inCharge)->get(route('cid.supervisory-review.dashboard', [
            'current_authority_id' => $oc->id,
        ]));
        $filtered->assertOk()
            ->assertSee($forwarded->case_number)
            ->assertDontSee($otherActive->case_number);
    }

    public function test_cmc_can_forward_to_prosecutions_and_return_requires_comments(): void
    {
        $registering = $this->officer('registering_officer');
        $inCharge = $this->officer('in_charge');
        $second = $this->officer('second_in_command');
        $oc = $this->officer('o_c');
        $cmc = $this->officer('cmc');
        $case = $this->case($registering);
        $this->actingAs($registering)->post(route('cid.supervisory-review.submit', $case), [
            'receiving_authority_id' => $inCharge->id,
            'submission_confirmed' => '1',
        ]);
        $this->start($case, $inCharge);
        $this->forward($case, $inCharge, $second, 'second_in_command');
        $this->start($case, $second);
        $this->forward($case, $second, $oc, 'o_c');
        $this->start($case, $oc);
        $this->forward($case, $oc, $cmc, 'cmc');
        $this->start($case, $cmc);
        $this->forwardAuthority($case, $cmc, 'prosecutions');
        $this->assertDatabaseHas('cases', ['id' => $case->id, 'cid_official_stage' => 'prosecutions', 'cid_official_status' => 'completed']);

        $secondCase = $this->case($registering);
        $this->actingAs($registering)->post(route('cid.supervisory-review.submit', $secondCase), [
            'receiving_authority_id' => $inCharge->id,
            'submission_confirmed' => '1',
        ]);
        $this->start($secondCase, $inCharge);
        $this->forward($secondCase, $inCharge, $second, 'second_in_command');
        $this->start($secondCase, $second);
        $this->forward($secondCase, $second, $oc, 'o_c');
        $this->start($secondCase, $oc);
        $this->forward($secondCase, $oc, $cmc, 'cmc');
        $this->start($secondCase, $cmc);
        $this->actingAs($cmc)->post(route('cid.supervisory-review.decision', $secondCase), [
            'decision' => 'return',
            'comments' => '',
            'reason_for_return' => '',
            'next_receiving_officer_id' => $oc->id,
            'next_receiving_authority' => 'o_c',
        ])->assertSessionHasErrors(['comments', 'reason_for_return']);
    }

    public function test_resubmission_cannot_bypass_in_charge_and_official_pdf_is_stage_restricted(): void
    {
        $registering = $this->officer('registering_officer');
        $inCharge = $this->officer('in_charge');
        $second = $this->officer('second_in_command');
        $oc = $this->officer('o_c');
        $case = $this->case($registering);
        $this->actingAs($registering)->post(route('cid.supervisory-review.submit', $case), [
            'receiving_authority_id' => $second->id,
            'submission_confirmed' => '1',
        ])->assertForbidden();
        $this->actingAs($registering)->post(route('cid.supervisory-review.submit', $case), [
            'receiving_authority_id' => $inCharge->id,
            'submission_confirmed' => '1',
        ]);
        $submission = CaseSubmission::where('case_id', $case->id)->where('workflow_type', 'official')->firstOrFail();
        $this->start($case, $inCharge);
        $this->forward($case, $inCharge, $second, 'second_in_command');
        $this->actingAs($second)->get(route('cid.submissions.case-file.pdf', $submission))->assertOk();
        $this->actingAs($oc)->get(route('cid.submissions.case-file.pdf', $submission))->assertForbidden();
    }

    private function officer(string $designation): User
    {
        $role = Role::create([
            'name' => 'Test '.str($designation)->headline(),
            'slug' => 'test_'.$designation.'_'.uniqid(),
            'description' => 'Test designation.',
        ]);
        foreach (['cid.supervisory.view', 'cid.supervisory.review', 'cid.supervisory.forward', 'cid.supervisory.return'] as $slug) {
            $permission = Permission::firstOrCreate(['slug' => $slug], ['name' => $slug, 'module' => 'cid']);
            $role->permissions()->attach($permission);
        }
        $user = User::factory()->create();
        $user->roles()->attach($role);
        CidSupervisoryAssignment::create([
            'user_id' => $user->id,
            'scope_type' => 'all',
            'scope_id' => null,
            'designation' => $designation,
            'active' => true,
        ]);

        return $user;
    }

    private function case(User $registering): PoliceCase
    {
        return PoliceCase::create([
            'case_number' => 'GPF/CID/TEST/'.uniqid(),
            'title' => 'Official CID workflow test',
            'category' => 'Theft',
            'investigating_officer' => $registering->name,
            'assigned_investigator' => $registering->name,
            'summary' => 'Investigation completed.',
            'status' => 'under_investigation',
            'administrative_status' => 'active',
            'workflow_status' => 'investigation_report_prepared',
            'registered_by' => $registering->id,
            'investigation_report' => str_repeat('Completed investigation report. ', 20),
        ]);
    }

    private function submission(PoliceCase $case, User $submitter, User $receiving): CaseSubmission
    {
        return CaseSubmission::create([
            'case_id' => $case->id,
            'submitted_by' => $submitter->id,
            'receiving_authority_id' => $receiving->id,
            'submission_reference' => 'GPF/CID/TEST/'.uniqid(),
            'status' => 'submitted',
            'workflow_type' => 'official',
            'submitted_at' => now(),
            'case_file' => ['case_registration' => $case->getAttributes()],
            'case_file_hash' => ['algorithm' => 'sha256', 'hash' => hash('sha256', uniqid())],
            'investigation_report' => str_repeat('Completed report. ', 10),
        ]);
    }

    private function start(PoliceCase $case, User $user): void
    {
        $this->actingAs($user)->post(route('cid.supervisory-review.start', $case))->assertRedirect();
    }

    private function forward(PoliceCase $case, User $user, User $next, string $authority): void
    {
        $this->actingAs($user)->post(route('cid.supervisory-review.decision', $case), [
            'decision' => 'forward',
            'comments' => 'The case file is complete and forwarded to the next authority.',
            'next_receiving_officer_id' => $next->id,
            'next_receiving_authority' => $authority,
        ])->assertRedirect();
    }

    private function return(PoliceCase $case, User $user, User $next, string $authority, string $reason): void
    {
        $this->actingAs($user)->post(route('cid.supervisory-review.decision', $case), [
            'decision' => 'return',
            'comments' => 'The file requires correction and is returned.',
            'reason_for_return' => $reason,
            'next_receiving_officer_id' => $next->id,
            'next_receiving_authority' => $authority,
        ])->assertRedirect();
    }

    private function forwardAuthority(PoliceCase $case, User $user, string $authority): void
    {
        $this->actingAs($user)->post(route('cid.supervisory-review.decision', $case), [
            'decision' => 'forward',
            'comments' => 'The case file is approved and forwarded to the applicable authority.',
            'next_receiving_authority' => $authority,
        ])->assertRedirect();
    }
}
