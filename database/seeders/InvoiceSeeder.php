<?php

namespace Database\Seeders;

use App\Models\Composer;
use App\Models\Invoice;
use Illuminate\Database\Seeder;

class InvoiceSeeder extends Seeder
{
    public function run(): void
    {
        $composers = Composer::all();
        if ($composers->isEmpty()) return;

        $statuses = ['paid', 'paid', 'unpaid', 'pending', 'cancelled'];
        $amounts = [1500000, 3200000, 4500000, 7800000, 12000000, 25000000, 5400000, 8900000];

        for ($i = 1; $i <= 40; $i++) {
            $composer = $composers[($i - 1) % $composers->count()];
            $numPad = str_pad($i, 3, '0', STR_PAD_LEFT);
            $issueDate = now()->subDays(rand(1, 180));

            Invoice::create([
                'composer_id'    => $composer->id,
                'invoice_number' => 'INV-2026-' . $numPad,
                'amount'         => $amounts[$i % count($amounts)],
                'issue_date'     => $issueDate->format('Y-m-d'),
                'due_date'       => $issueDate->copy()->addDays(30)->format('Y-m-d'),
                'status'         => $statuses[$i % count($statuses)],
            ]);
        }
    }
}
