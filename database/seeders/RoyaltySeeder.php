<?php

namespace Database\Seeders;

use App\Models\Composer;
use App\Models\Invoice;
use App\Models\Royalty;
use App\Models\SongAsset;
use Illuminate\Database\Seeder;

class RoyaltySeeder extends Seeder
{
    public function run(): void
    {
        $songAssets = SongAsset::all();
        $invoices = Invoice::all();

        if ($songAssets->isEmpty()) return;

        $platforms = ['Spotify', 'Apple Music', 'YouTube Music', 'Joox', 'Amazon Music', 'TikTok Music'];
        $statuses = ['processed', 'processed', 'processed', 'pending'];

        for ($i = 1; $i <= 100; $i++) {
            $song = $songAssets[($i - 1) % $songAssets->count()];
            $invoice = ($i <= $invoices->count()) ? $invoices[$i - 1] : null;
            
            $gross = rand(500, 15000) * 1000;
            $net = $gross * 0.75; // 75% net share
            $earnedDate = now()->subDays(rand(1, 180));

            Royalty::create([
                'song_asset_id' => $song->id,
                'composer_id'   => $song->composer_id,
                'invoice_id'    => $invoice?->id,
                'gross_amount'  => $gross,
                'net_amount'    => $net,
                'platform'      => $platforms[$i % count($platforms)],
                'earned_date'   => $earnedDate->format('Y-m-d'),
                'status'        => $statuses[$i % count($statuses)],
            ]);
        }
    }
}
