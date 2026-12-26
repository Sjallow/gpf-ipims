<?php

namespace Tests\Feature;

use App\Models\EventPermit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OperationsEventPermitTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_event_application_form_is_available(): void
    {
        $response = $this->get(route('operations.public.apply'));

        $response->assertOk();
        $response->assertSee('Event Permit Application');
    }

    public function test_valid_public_application_creates_event_permit_request(): void
    {
        $response = $this->post(route('operations.public.apply.store'), [
            'applicant_name' => 'Aisha Touray',
            'organization' => 'Community Events',
            'telephone' => '+220 700 0000',
            'email' => 'aisha@example.com',
            'event_name' => 'Banjul Community Day',
            'event_type' => 'Community event',
            'starts_at' => now()->addDays(30)->format('Y-m-d H:i'),
            'ends_at' => now()->addDays(30)->addHours(5)->format('Y-m-d H:i'),
            'venue' => 'Independence Stadium',
            'address' => 'Banjul, The Gambia',
            'expected_attendees' => 500,
            'event_description' => 'A public community awareness event.',
            'public_safety_plan' => 'Entrances, emergency route and marshals.',
            'piu_deployment_requested' => '1',
        ]);

        $response->assertRedirect(route('operations.public.apply'));
        $response->assertSessionHas('permit_reference');
        $this->assertDatabaseHas('event_permits', [
            'applicant_name' => 'Aisha Touray',
            'event_name' => 'Banjul Community Day',
            'status' => 'submitted',
            'piu_deployment_requested' => true,
        ]);
        $this->assertSame(1, EventPermit::count());
    }

    public function test_public_application_requires_core_event_information(): void
    {
        $response = $this->from(route('operations.public.apply'))
            ->post(route('operations.public.apply.store'), []);

        $response->assertRedirect(route('operations.public.apply'));
        $response->assertSessionHasErrors([
            'applicant_name',
            'telephone',
            'event_name',
            'event_type',
            'starts_at',
            'ends_at',
            'venue',
            'address',
            'event_description',
        ]);
        $this->assertSame(0, EventPermit::count());
    }
}
