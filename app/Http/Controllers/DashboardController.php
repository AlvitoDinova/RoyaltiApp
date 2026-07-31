<?php

namespace App\Http\Controllers;

use App\Models\Composer;
use App\Models\Contract;
use App\Models\Invoice;
use App\Models\Royalty;
use App\Models\SongAsset;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the main Dashboard Monitoring page with real MySQL aggregations and Chart.js datasets.
     *
     * @return View
     */
    public function index(): View
    {
        // 1. Core Summary Metrics from MySQL
        $summary = [
            'total_composers' => Composer::count(),
            'total_assets'    => SongAsset::count(),
            'total_contracts' => Contract::count(),
            'total_invoices'  => Invoice::count(),
            'total_royalties' => Royalty::sum('net_amount'),
        ];

        // 2. Royalty Monthly Trend Chart Data (Last 6 Months)
        $months = collect();
        $royaltyMonthlyData = collect();

        for ($i = 5; $i >= 0; $i--) {
            $monthDate = Carbon::now()->subMonths($i);
            $monthLabel = format_indonesian_date($monthDate, 'M Y');
            $months->push($monthLabel);

            $monthlySum = Royalty::whereYear('earned_date', $monthDate->year)
                ->whereMonth('earned_date', $monthDate->month)
                ->sum('net_amount');

            $royaltyMonthlyData->push((float) $monthlySum);
        }

        $royaltyChart = [
            'labels' => $months->toArray(),
            'values' => $royaltyMonthlyData->toArray(),
        ];

        // 3. Invoice Distribution Chart Data by Status
        $invoiceCounts = Invoice::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        $invoiceChart = [
            'labels' => ['Paid (Lunas)', 'Pending (Terunda)', 'Unpaid (Belum Dibayar)', 'Cancelled (Batal)'],
            'values' => [
                $invoiceCounts['paid'] ?? 0,
                $invoiceCounts['pending'] ?? 0,
                $invoiceCounts['unpaid'] ?? 0,
                $invoiceCounts['cancelled'] ?? 0,
            ]
        ];

        // 4. Recent 5 Invoices with Composer Relation
        $recentInvoices = Invoice::with('composer')
            ->orderBy('issue_date', 'desc')
            ->limit(5)
            ->get();

        // 5. Latest 5 Royalty Records with Song Asset & Composer Relation
        $latestRoyalties = Royalty::with(['songAsset', 'composer'])
            ->orderBy('earned_date', 'desc')
            ->limit(5)
            ->get();

        return view('dashboard.index', compact(
            'summary',
            'royaltyChart',
            'invoiceChart',
            'recentInvoices',
            'latestRoyalties'
        ));
    }
}
