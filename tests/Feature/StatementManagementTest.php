<?php

namespace Tests\Feature;

use App\Models\CasePerson;
use App\Models\Division;
use App\Models\Permission;
use App\Models\PoliceCase;
use App\Models\PoliceStation;
use App\Models\Region;
use App\Models\Role;
use App\Models\Statement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StatementManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_statement_is_created_as_draft_submitted_and_audited(): void
    {
        $user = $this->statementOfficer();
        $case = $this->case();
        $person = CasePerson::create([
            'case_id' => $case->id,
            'person_type' => 'witness',
            'name' => 'Witness One',
            'created_by' => $user->id,
        ]);
        $station = $this->station($user);

        $response = $this->actingAs($user)->post(route('cid.cases.statements.store', $case), [
            'category' => 'witness',
            'person_id' => $person->id,
            'recording_officer_id' => $user->id,
            'recording_officer_name' => $user->name,
            'police_station_id' => $station->id,
            'obtained_at' => '2026-12-30 08:00',
            'location' => 'Central Station interview room',
            'language' => 'English',
            'statement_text' => 'The witness saw the accused near the scene at 08:00.',
            'acknowledgement_status' => 'acknowledged',
            'signature_status' => 'signed',
            'confidentiality' => 'internal',
        ]);

        $response->assertRedirect(route('cid.cases.show', ['case' => $case, 'tab' => 'statements']));
        $statement = Statement::firstOrFail();
        $response->assertSessionHas('statement_action', "Statement {$statement->reference_number} saved as draft.");
        $this->assertSame('draft', $statement->status);
        $this->assertStringStartsWith('GPF/STMT/WIT/2026/', $statement->reference_number);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'created',
            'module' => 'statements',
            'auditable_type' => Statement::class,
            'auditable_id' => $statement->id,
        ]);

        $submit = $this->actingAs($user)->post(route('cid.statements.submit', $statement));
        $submit->assertRedirect();
        $this->assertDatabaseHas('statements', [
            'id' => $statement->id,
            'status' => 'submitted',
            'submitted_by' => $user->id,
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'submitted',
            'module' => 'statements',
            'auditable_id' => $statement->id,
        ]);
    }

    public function test_witness_statement_validation_preserves_submitted_values(): void
    {
        $user = $this->statementOfficer();
        $case = $this->case();
        $person = CasePerson::create([
            'case_id' => $case->id,
            'person_type' => 'witness',
            'name' => 'Witness One',
            'created_by' => $user->id,
        ]);
        $station = $this->station($user);

        $response = $this->actingAs($user)->from(route('cid.cases.show', ['case' => $case, 'tab' => 'statements']))
            ->post(route('cid.cases.statements.store', $case), [
                'category' => 'witness',
                'person_id' => $person->id,
                'recording_officer_name' => $user->name,
                'police_station_id' => $station->id,
                'obtained_at' => '2026-12-30 08:00',
                'location' => 'Central Station interview room',
                'language' => 'English',
                'statement_text' => 'Too short',
                'acknowledgement_status' => 'acknowledged',
                'signature_status' => 'signed',
                'confidentiality' => 'internal',
            ]);

        $response->assertRedirect(route('cid.cases.show', ['case' => $case, 'tab' => 'statements']));
        $response->assertSessionHasErrors('statement_text');
        $response->assertSessionHasInput([
            'category' => 'witness',
            'person_id' => $person->id,
            'statement_text' => 'Too short',
        ]);
        $this->assertDatabaseCount('statements', 0);
    }

    public function test_correction_is_separate_auditable_statement_and_no_edit_delete_routes_exist(): void
    {
        $user = $this->statementOfficer();
        $case = $this->case();
        $person = CasePerson::create([
            'case_id' => $case->id,
            'person_type' => 'suspect',
            'name' => 'Suspect One',
            'created_by' => $user->id,
        ]);
        $station = $this->station($user);
        $statement = Statement::create([
            'case_id' => $case->id,
            'reference_number' => 'GPF/TEST/'.uniqid(),
            'category' => 'voluntary',
            'relation_type' => 'original',
            'version_number' => 1,
            'person_id' => $person->id,
            'recording_officer_name' => $user->name,
            'police_station_id' => $station->id,
            'obtained_at' => '2026-12-30 08:00',
            'location' => 'Central Station',
            'language' => 'English',
            'statement_text' => 'Original voluntary statement.',
            'acknowledgement_status' => 'acknowledged',
            'signature_status' => 'signed',
            'confidentiality' => 'internal',
            'status' => 'submitted',
            'created_by' => $user->id,
            'submitted_by' => $user->id,
            'submitted_at' => now(),
        ]);

        $response = $this->actingAs($user)->post(route('cid.statements.related.store', $statement), [
            'relation_type' => 'correction',
            'modification_reason' => 'The time in the original statement was incorrect.',
            'statement_text' => 'Corrected voluntary statement with the accurate time.',
            'recording_officer_name' => $user->name,
            'police_station_id' => $station->id,
            'obtained_at' => '2026-12-30 09:00',
            'location' => 'Central Station',
            'language' => 'English',
            'acknowledgement_status' => 'acknowledged',
            'signature_status' => 'signed',
            'confidentiality' => 'internal',
        ]);

        $response->assertRedirect();
        $correction = Statement::where('relation_type', 'correction')->firstOrFail();
        $this->assertSame($statement->id, $correction->parent_statement_id);
        $this->assertSame('draft', $correction->status);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'modified',
            'module' => 'statements',
            'auditable_id' => $correction->id,
        ]);

        $this->actingAs($user)->put('/cid/statements/'.$statement->id)->assertNotFound();
        $this->actingAs($user)->delete('/cid/statements/'.$statement->id)->assertNotFound();
    }

    private function statementOfficer(): User
    {
        $permissions = [
            'statements.view',
            'statements.create',
            'statements.submit',
            'statements.correct',
            'statements.download',
        ];

        $role = Role::create([
            'name' => 'Statement Officer',
            'slug' => 'statement_officer',
            'description' => 'Test statement officer.',
        ]);
        foreach ($permissions as $slug) {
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

    private function case(): PoliceCase
    {
        return PoliceCase::create([
            'case_number' => 'GPF/TEST/'.uniqid(),
            'title' => 'Statement test case',
            'category' => 'Theft',
            'investigating_officer' => 'Test Officer',
            'summary' => 'Statement management test.',
            'status' => 'pending',
        ]);
    }

    private function station(User $user): PoliceStation
    {
        $region = Region::create([
            'name' => 'Test Region '.uniqid(),
            'code' => 'REG'.uniqid(),
            'status' => 'active',
            'created_by' => $user->id,
        ]);
        $division = Division::create([
            'region_id' => $region->id,
            'name' => 'Test Division '.uniqid(),
            'code' => 'DIV'.uniqid(),
            'status' => 'active',
            'created_by' => $user->id,
        ]);

        return PoliceStation::create([
            'division_id' => $division->id,
            'name' => 'Central Station '.uniqid(),
            'code' => 'CENTRAL'.uniqid(),
            'status' => 'active',
            'created_by' => $user->id,
        ]);
    }
}
