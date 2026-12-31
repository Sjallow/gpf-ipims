<?php

namespace Tests\Feature;

use App\Models\Evidence;
use App\Models\Permission;
use App\Models\PoliceCase;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EvidenceManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_evidence_registration_remains_available_and_audited(): void
    {
        $role = Role::create([
            'name' => 'Evidence Officer',
            'slug' => 'evidence_officer',
            'description' => 'Test evidence officer.',
        ]);
        foreach (['evidence.view', 'evidence.create'] as $slug) {
            $permission = Permission::firstOrCreate(['slug' => $slug], [
                'name' => $slug,
                'module' => 'evidence',
            ]);
            $role->permissions()->attach($permission);
        }
        $user = User::factory()->create();
        $user->roles()->attach($role);
        $case = PoliceCase::create([
            'case_number' => 'GPF/EVIDENCE/'.uniqid(),
            'title' => 'Evidence test case',
            'category' => 'Theft',
            'investigating_officer' => $user->name,
            'summary' => 'Evidence management test.',
            'status' => 'pending',
        ]);

        $this->actingAs($user)->post(route('evidence.store'), [
            'case_id' => $case->id,
            'exhibit_number' => 'GPF/EX/'.uniqid(),
            'name' => 'Recovered phone',
            'evidence_type' => 'Electronic device',
            'description' => 'Phone recovered from scene.',
            'status' => 'registered',
        ])->assertRedirect(route('evidence.index'));

        $evidence = Evidence::firstOrFail();
        $this->assertSame($case->id, $evidence->case_id);
        $this->assertSame($user->id, $evidence->registered_by);
    }
}
