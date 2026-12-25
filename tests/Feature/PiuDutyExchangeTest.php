<?php

namespace Tests\Feature;

use App\Http\Middleware\CheckPermission;
use App\Models\PiuDutyPeriod;
use App\Models\User;
use Database\Seeders\PiuCompanySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PiuDutyExchangeTest extends TestCase
{
    use RefreshDatabase;

    public function test_duty_exchange_starts_a_24_hour_period_for_the_next_company(): void
    {
        $this->seed(PiuCompanySeeder::class);
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->withoutMiddleware(CheckPermission::class)
            ->post(route('piu.duty-exchange'), [
                'handover_notes' => 'Equipment and post log transferred.',
            ]);

        $response->assertRedirect(route('piu.headquarters'));
        $response->assertSessionHas('piu_action');

        $period = PiuDutyPeriod::with('company')->firstOrFail();

        $this->assertSame('Delta Company', $period->company->name);
        $this->assertSame('Regular PIU duty', $period->duty_type);
        $this->assertSame('on_duty', $period->status);
        $this->assertEquals(24, $period->starts_at->diffInHours($period->ends_at));
    }

    public function test_duty_exchange_cycles_to_vip_company_after_delta(): void
    {
        $this->seed(PiuCompanySeeder::class);
        $user = User::factory()->create();

        $this->actingAs($user)
            ->withoutMiddleware(CheckPermission::class)
            ->post(route('piu.duty-exchange'));

        $this->actingAs($user)
            ->withoutMiddleware(CheckPermission::class)
            ->post(route('piu.duty-exchange'));

        $period = PiuDutyPeriod::with('company')
            ->where('status', 'on_duty')
            ->firstOrFail();

        $this->assertSame('VIP Company', $period->company->name);
        $this->assertSame('VIP protection', $period->duty_type);
        $this->assertSame(1, PiuDutyPeriod::where('status', 'completed')->count());
    }
}
