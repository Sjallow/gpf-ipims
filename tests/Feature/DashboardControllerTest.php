<?php

namespace Tests\Feature;

use App\Http\Controllers\DashboardController;
use App\Models\Investigation;
use App\Models\PoliceCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_reports_registered_cases_and_investigation_status_counts(): void
    {
        $pendingCase = PoliceCase::create([
            'case_number' => 'GPF/SRK/2026/00001',
            'title' => 'Pending case',
            'category' => 'Theft',
            'investigating_officer' => 'Officer One',
            'summary' => 'Pending investigation.',
            'status' => 'pending',
        ]);

        $completedCase = PoliceCase::create([
            'case_number' => 'GPF/SRK/2026/00002',
            'title' => 'Completed case',
            'category' => 'Assault',
            'investigating_officer' => 'Officer Two',
            'summary' => 'Completed investigation.',
            'status' => 'completed',
        ]);

        Investigation::create([
            'case_id' => $pendingCase->id,
            'status' => 'pending',
            'officer' => 'Officer One',
        ]);

        Investigation::create([
            'case_id' => $completedCase->id,
            'status' => 'completed',
            'officer' => 'Officer Two',
        ]);

        $view = app(DashboardController::class)();
        $data = $view->getData();

        $this->assertSame(2, $data['registeredCases']);
        $this->assertSame(1, $data['pendingInvestigations']);
        $this->assertSame(1, $data['completedInvestigations']);
    }
}
