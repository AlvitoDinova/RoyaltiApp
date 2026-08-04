<?php

namespace Database\Seeders;

use App\Models\Composer;
use App\Models\Contract;
use App\Models\SongAsset;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class ContractSeeder extends Seeder
{
    public function run(): void
    {
        $types    = Contract::contractTypeOptions();
        $statuses = Contract::statusOptions();

        $composers = Composer::has('songAssets')->with('songAssets')->get();

        if ($composers->isEmpty()) {
            $this->command->warn('No composers with assets found.');
            return;
        }

        $royaltyRates = [70.00, 75.00, 80.00, 85.00, 60.00, 65.00, 72.50, 77.50, 82.00, 50.00];

        // Start after the existing max number to avoid unique conflicts
        $existingMax = (int) \Illuminate\Support\Facades\DB::table('contracts')
            ->selectRaw("MAX(CAST(SUBSTRING_INDEX(contract_number, '-', -1) AS UNSIGNED)) as max_num")
            ->value('max_num');

        $count = 0;
        $globalNum = $existingMax + 1;

        foreach ($composers as $composer) {
            foreach ($composer->songAssets->take(3) as $idx => $asset) {
                $startDate = Carbon::now()->subMonths(rand(1, 24));
                $endDate   = $startDate->copy()->addYears(rand(1, 3));
                $isExpired = $endDate->isPast();

                $status = match(true) {
                    $isExpired          => 'Expired',
                    $count % 8 === 0    => 'Draft',
                    $count % 9 === 0    => 'Terminated',
                    default             => 'Active',
                };

                $year     = $startDate->year;

                Contract::create([
                    'contract_number'    => sprintf('CTR-%d-%03d', $year, $globalNum),
                    'composer_id'        => $composer->id,
                    'asset_id'           => $asset->id,
                    'contract_type'      => $types[$count % count($types)],
                    'royalty_percentage' => $royaltyRates[$count % count($royaltyRates)],
                    'minimum_guarantee'  => ($count % 4 === 0) ? rand(5000000, 50000000) : null,
                    'start_date'         => $startDate->format('Y-m-d'),
                    'end_date'           => $endDate->format('Y-m-d'),
                    'status'             => $status,
                    'notes'              => ($count % 5 === 0) ? 'Kontrak ini memerlukan perpanjangan sebelum tanggal berakhir.' : null,
                    'created_by'         => 'Seeder',
                    'updated_by'         => 'Seeder',
                    'created_at'         => $startDate,
                    'updated_at'         => $startDate,
                ]);

                $count++;
                $globalNum++;
                if ($count >= 40) break;
            }
            if ($count >= 40) break;
        }

        $this->command->info("✅  ContractSeeder: {$count} contracts seeded.");
    }
}
