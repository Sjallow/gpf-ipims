<?php

namespace App\Console\Commands;

use App\Models\PiuCompany;
use App\Models\PiuDutyPeriod;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

#[Signature('piu:duty:exchange-expired')]
#[Description('Exchange PIU duty periods that have reached 24 hours')]
class PiuExchangeExpiredDuty extends Command
{
    public function handle(): int
    {
        $exchanged = 0;

        DB::transaction(function () use (&$exchanged) {
            $expired = PiuDutyPeriod::where('status', 'on_duty')
                ->where('ends_at', '<=', now())
                ->lockForUpdate()
                ->get();

            $companies = PiuCompany::where('is_active', true)->orderBy('rotation_order')->get();

            foreach ($expired as $period) {
                if ($companies->isEmpty()) {
                    break;
                }

                $period->update([
                    'status' => 'completed',
                    'handover_notes' => $period->handover_notes ?: 'Automatically completed after 24-hour duty period.',
                ]);

                $currentIndex = $companies->search(fn (PiuCompany $company) => $company->id === $period->company_id);
                $nextCompany = $currentIndex === false
                    ? $companies->first()
                    : $companies->get(($currentIndex + 1) % $companies->count());

                PiuDutyPeriod::create([
                    'company_id' => $nextCompany->id,
                    'duty_type' => $this->dutyTypeFor($nextCompany),
                    'starts_at' => now(),
                    'ends_at' => now()->addHours(24),
                    'status' => 'on_duty',
                ]);

                $exchanged++;
            }
        });

        $this->info("PIU duty exchanges completed: {$exchanged}");

        return self::SUCCESS;
    }

    private function dutyTypeFor(PiuCompany $company): string
    {
        return match (strtolower($company->code)) {
            'vip' => 'VIP protection',
            'alpha' => 'Daily piquet and guard-post',
            default => 'Regular PIU duty',
        };
    }
}
