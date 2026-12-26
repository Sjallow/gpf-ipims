<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\Role;
use App\Models\TrafficLaw;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TrafficManagementTest extends TestCase
{
    use RefreshDatabase;

    private function trafficUser(): User
    {
        $role = Role::create([
            'name' => 'Traffic Officer',
            'slug' => 'traffic_officer_test',
            'description' => 'Traffic test role.',
        ]);

        foreach (['traffic.view', 'traffic.create', 'traffic.update', 'traffic.delete'] as $slug) {
            $permission = Permission::create([
                'name' => $slug,
                'slug' => $slug,
                'module' => 'traffic',
            ]);
            $role->permissions()->attach($permission);
        }

        $user = User::factory()->create();
        $user->roles()->attach($role);

        return $user;
    }

    public function test_traffic_management_page_is_available_to_authorized_user(): void
    {
        $this->actingAs($this->trafficUser())
            ->get(route('traffic.index'))
            ->assertOk()
            ->assertSee('Traffic Management');
    }

    public function test_traffic_law_fine_and_spot_check_can_be_recorded(): void
    {
        $user = $this->trafficUser();

        $this->actingAs($user)
            ->post(route('traffic.laws.store'), [
                'reference' => 'LAW-001',
                'title' => 'Speed limit offence',
                'description' => 'Exceeding the posted speed limit.',
                'default_fine' => 500,
                'is_active' => '1',
            ])
            ->assertRedirect();

        $lawId = TrafficLaw::where('reference', 'LAW-001')->value('id');

        $this->actingAs($user)
            ->post(route('traffic.fines.store'), [
                'reference' => 'FINE-001',
                'traffic_law_id' => $lawId,
                'offender_name' => 'Test Driver',
                'driving_license_number' => 'DL-001',
                'vehicle_registration' => 'GR-1234-A',
                'offence' => 'Speed limit offence',
                'notes' => 'Recorded during patrol.',
                'location' => 'Westfield',
                'amount' => 500,
                'status' => 'unpaid',
                'issued_at' => '2026-12-25 10:00',
            ])
            ->assertRedirect();

        $this->actingAs($user)
            ->post(route('traffic.spot-checks.store'), [
                'reference' => 'CHECK-001',
                'location' => 'Westfield',
                'checked_at' => '2026-12-25 10:30',
                'vehicle_registration' => 'GR-1234-A',
                'driver_name' => 'Test Driver',
                'driving_license_number' => 'DL-001',
                'outcome' => 'Documents verified',
                'observations' => 'No additional defects observed.',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('traffic_laws', ['reference' => 'LAW-001']);
        $this->assertDatabaseHas('traffic_fines', ['reference' => 'FINE-001', 'issued_by' => $user->id]);
        $this->assertDatabaseHas('traffic_spot_checks', ['reference' => 'CHECK-001', 'checked_by' => $user->id]);
    }
}
