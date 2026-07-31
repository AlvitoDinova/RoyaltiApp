<?php

namespace Database\Seeders;

use App\Models\Composer;
use App\Models\Contract;
use Illuminate\Database\Seeder;

class ContractSeeder extends Seeder
{
    public function run(): void
    {
        $composers = Composer::all();
        if ($composers->isEmpty()) return;

        $statuses = ['active', 'active', 'active', 'pending', 'expired'];
        $rates = [70.00, 75.00, 80.00, 85.00, 65.00];

        for ($i = 1; $i <= 30; $i++) {
            $composer = $composers[($i - 1) % $composers->count()];
            $numPad = str_pad($i, 3, '0', STR_PAD_LEFT);

            Contract::create([
                'composer_id'     => $composer->id,
                'contract_number' => 'CTR-2026-' . $numPad,
                'royalty_rate'    => $rates[$i % count($rates)],
                'start_date'      => now()->subYear()->format('Y-m-d'),
                'end_date'        => now()->addYears(2)->format('Y-m-d'),
                'status'          => $statuses[$i % count($statuses)],
            ]);
        }
    }
}
