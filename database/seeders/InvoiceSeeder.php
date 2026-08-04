<?php

namespace Database\Seeders;

use App\Models\Composer;
use App\Models\Contract;
use App\Models\Invoice;
use Illuminate\Database\Seeder;

class InvoiceSeeder extends Seeder
{
    public function run(): void
    {
        $composers = Composer::all();
        $contracts = Contract::all();

        if ($composers->isEmpty()) {
            return;
        }

        $statuses = ['Draft', 'Unpaid', 'Paid', 'Cancelled'];

        // Generate 35 realistic invoice records
        for ($i = 1; $i <= 35; $i++) {
            $composer = $composers->random();
            $composerContracts = $contracts->where('composer_id', $composer->id);
            $contract = $composerContracts->isNotEmpty() ? $composerContracts->random() : null;

            $status = $statuses[($i - 1) % count($statuses)];
            $issueDate = now()->subDays(rand(5, 90));
            $dueDate   = (clone $issueDate)->addDays(30);

            $amount = rand(15, 250) * 100000; // e.g. Rp 1.500.000 - Rp 25.000.000
            $ppn    = round($amount * 0.11, 2); // 11% PPN
            $pph    = round($amount * 0.02, 2); // 2% PPh 23
            $grandTotal = max(0, $amount + $ppn - $pph);

            $invNum = sprintf('INV-2026-%04d', $i);

            Invoice::firstOrCreate(
                ['invoice_number' => $invNum],
                [
                    'composer_id'  => $composer->id,
                    'contract_id'  => $contract?->id,
                    'issue_date'   => $issueDate->format('Y-m-d'),
                    'due_date'     => $dueDate->format('Y-m-d'),
                    'amount'       => $amount,
                    'ppn'          => $ppn,
                    'pph'          => $pph,
                    'grand_total'  => $grandTotal,
                    'status'       => $status,
                    'notes'        => "Pembayaran Royalti Periode Q" . rand(1, 4) . " - " . ($contract ? $contract->contract_number : 'Umum'),
                    'created_by'   => 'Admin',
                    'updated_by'   => 'Admin',
                ]
            );
        }
    }
}
