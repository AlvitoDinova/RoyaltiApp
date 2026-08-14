<?php

namespace App\Http\Controllers;

use App\Models\Composer;
use App\Models\Contract;
use App\Models\Invoice;
use App\Models\Royalty;
use App\Models\SongAsset;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the Executive Business Intelligence Dashboard with summary metrics,
     * analytical charts, top lists, and system telemetry.
     */
    public function index(): View
    {
        // 1. Core Summary Metrics (8 Summary Cards)
        $totalComposers  = Composer::count();
        $totalAssets     = SongAsset::count();
        $activeContracts = Contract::where('status', 'Active')->count();
        $totalInvoices   = Invoice::count();
        $totalRoyalties  = Royalty::count();
        $totalRevenue    = (float) Royalty::sum('gross_amount');
        $royaltyPaid     = (float) Royalty::where('status', 'Paid')->sum('royalty_amount');
        $royaltyPending  = (float) Royalty::where('status', 'Pending')->sum('royalty_amount');

        $summary = [
            'total_composers'  => $totalComposers,
            'total_assets'     => $totalAssets,
            'active_contracts' => $activeContracts,
            'total_invoices'   => $totalInvoices,
            'total_royalties'  => $totalRoyalties,
            'total_revenue'    => $totalRevenue,
            'royalty_paid'     => $royaltyPaid,
            'royalty_pending'  => $royaltyPending,
        ];

        // 2. Chart 1: Royalty Monthly Trend (Last 12 Months)
        $trendMonths = collect();
        $trendValues = collect();

        for ($i = 11; $i >= 0; $i--) {
            $monthDate  = Carbon::now()->subMonths($i);
            $monthLabel = format_indonesian_date($monthDate, 'M Y');
            $trendMonths->push($monthLabel);

            $monthlySum = Royalty::whereYear('earned_date', $monthDate->year)
                ->whereMonth('earned_date', $monthDate->month)
                ->sum('royalty_amount');

            $trendValues->push((float) $monthlySum);
        }

        $royaltyTrendChart = [
            'labels' => $trendMonths->toArray(),
            'values' => $trendValues->toArray(),
        ];

        // 3. Chart 2: Invoice Status Distribution (Paid, Pending, Overdue, Cancelled)
        $invoicePaid      = Invoice::where('status', 'Paid')->count();
        $invoiceCancelled = Invoice::where('status', 'Cancelled')->count();
        $invoiceOverdue   = Invoice::whereNotIn('status', ['Paid', 'Cancelled'])
            ->where('due_date', '<', now())
            ->count();
        $invoicePending   = Invoice::whereNotIn('status', ['Paid', 'Cancelled'])
            ->where(function ($q) {
                $q->whereNull('due_date')->orWhere('due_date', '>=', now());
            })
            ->count();

        $invoiceStatusChart = [
            'labels' => ['Paid (Lunas)', 'Pending (Terunda)', 'Overdue (Jatuh Tempo)', 'Cancelled (Batal)'],
            'values' => [$invoicePaid, $invoicePending, $invoiceOverdue, $invoiceCancelled],
        ];

        // 4. Chart 3: Contract Type Distribution
        $contractTypeCounts = Contract::select('contract_type', DB::raw('count(*) as count'))
            ->groupBy('contract_type')
            ->pluck('count', 'contract_type')
            ->toArray();

        $contractTypesChart = [
            'labels' => array_keys($contractTypeCounts),
            'values' => array_values($contractTypeCounts),
        ];

        // 5. Chart 4: Top 10 Composers by Royalty
        $top10ComposersData = Composer::withSum('royalties', 'royalty_amount')
            ->orderByDesc('royalties_sum_royalty_amount')
            ->take(10)
            ->get();

        $top10ComposersChart = [
            'labels' => $top10ComposersData->pluck('full_name')->toArray(),
            'values' => $top10ComposersData->pluck('royalties_sum_royalty_amount')->map(fn($v) => (float)($v ?? 0))->toArray(),
        ];

        // 6. Top 5 Composers Table
        $top5Composers = Composer::withCount('songAssets')
            ->withSum('royalties', 'royalty_amount')
            ->orderByDesc('royalties_sum_royalty_amount')
            ->take(5)
            ->get();

        // 7. Latest 5 Contracts Table
        $latestContracts = Contract::with('composer')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // 8. Recent Activities (Latest 10 logs)
        $recentActivities = ActivityLog::with('user')
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        // 9. System Summary Telemetry
        $totalContracts = Contract::count();
        $systemSummary = [
            'db_records'   => $totalComposers + $totalAssets + $totalContracts + $totalInvoices + $totalRoyalties,
            'last_updated' => format_indonesian_date(now(), 'd F Y') . ' ' . now()->format('H:i'),
            'laravel_ver'  => app()->version(),
            'php_ver'      => PHP_VERSION,
            'app_ver'      => 'v1.0.0',
        ];

        return view('dashboard.index', compact(
            'summary',
            'royaltyTrendChart',
            'invoiceStatusChart',
            'contractTypesChart',
            'top10ComposersChart',
            'top5Composers',
            'latestContracts',
            'recentActivities',
            'systemSummary'
        ));
    }
}
