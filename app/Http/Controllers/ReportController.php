<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Composer;
use App\Models\Contract;
use App\Models\Invoice;
use App\Models\Royalty;
use App\Models\SongAsset;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportController extends Controller
{
    /**
     * Display the Executive Reporting Center with analytics, summaries, insights, and report exports.
     */
    public function index(Request $request): View
    {
        // ── 1. Apply Filters ──
        $startDate = $request->input('start_date');
        $endDate   = $request->input('end_date');
        $composerId = $request->input('composer_id');
        $platform   = $request->input('platform');
        $contractType = $request->input('contract_type');
        $invoiceStatus = $request->input('invoice_status');
        $royaltyStatus = $request->input('royalty_status');

        // ── 2. Executive Summary Metrics (8 Summary Cards) ──
        $execSummary = [
            'total_composers'  => Composer::count(),
            'total_assets'     => SongAsset::count(),
            'total_contracts'  => Contract::count(),
            'total_invoices'   => Invoice::count(),
            'total_royalties'  => Royalty::count(),
            'total_revenue'    => (float) Royalty::sum('gross_amount'),
            'total_paid_royalty' => (float) Royalty::where('status', 'Paid')->sum('royalty_amount'),
            'pending_royalty'  => (float) Royalty::where('status', 'Pending')->sum('royalty_amount'),
        ];

        // ── 3. Filtered Royalty Base Query ──
        $royaltyQuery = Royalty::with(['composer', 'songAsset', 'contract', 'invoice'])
            ->filter(['composer_id' => $composerId, 'platform' => $platform, 'status' => $royaltyStatus, 'period_start' => $startDate, 'period_end' => $endDate]);

        // ── 4. Revenue Report Section ──
        $totalGrossRevenue = (float) (clone $royaltyQuery)->sum('gross_amount');
        $totalPlatformFee  = (float) (clone $royaltyQuery)->sum('platform_fee');
        $totalNetRevenue   = (float) (clone $royaltyQuery)->sum('net_amount');
        $totalRoyaltyAmount = (float) (clone $royaltyQuery)->sum('royalty_amount');
        $avgRoyaltyAmount  = (clone $royaltyQuery)->count() > 0 ? $totalRoyaltyAmount / (clone $royaltyQuery)->count() : 0;

        $revenueReport = [
            'gross'   => $totalGrossRevenue,
            'fee'     => $totalPlatformFee,
            'net'     => $totalNetRevenue,
            'royalty' => $totalRoyaltyAmount,
            'avg'     => $avgRoyaltyAmount,
        ];

        // Monthly Revenue Trend Chart (Last 12 Months)
        $trendMonths = collect();
        $trendValues = collect();

        for ($i = 11; $i >= 0; $i--) {
            $monthDate  = Carbon::now()->subMonths($i);
            $monthLabel = format_indonesian_date($monthDate, 'M Y');
            $trendMonths->push($monthLabel);

            $monthlyGross = Royalty::whereYear('earned_date', $monthDate->year)
                ->whereMonth('earned_date', $monthDate->month)
                ->sum('gross_amount');

            $trendValues->push((float) $monthlyGross);
        }

        $revenueTrendChart = [
            'labels' => $trendMonths->toArray(),
            'values' => $trendValues->toArray(),
        ];

        // ── 5. Composer Performance (Top 10) ──
        $topComposers = Composer::withCount(['songAssets', 'contracts'])
            ->withSum('royalties as total_gross', 'gross_amount')
            ->withSum('royalties as total_royalty', 'royalty_amount')
            ->orderByDesc('total_royalty')
            ->take(10)
            ->get();

        // ── 6. Song Asset Performance (Top 10) ──
        $topAssets = SongAsset::with('composer')
            ->withSum('royalties as total_gross', 'gross_amount')
            ->withSum('royalties as total_royalty', 'royalty_amount')
            ->orderByDesc('total_royalty')
            ->take(10)
            ->get();

        // ── 7. Contract Report ──
        $contractStats = [
            'active'  => Contract::where('status', 'Active')->count(),
            'expired' => Contract::where('status', 'Expired')->count(),
            'draft'   => Contract::where('status', 'Draft')->count(),
        ];

        $latestContractsList = Contract::with('composer')
            ->when($contractType, fn($q) => $q->where('contract_type', $contractType))
            ->orderBy('created_at', 'desc')
            ->take(6)
            ->get();

        // ── 8. Invoice Report ──
        $invoiceStats = [
            'paid'      => Invoice::where('status', 'Paid')->count(),
            'pending'   => Invoice::where('status', 'Unpaid')->where(fn($q) => $q->whereNull('due_date')->orWhere('due_date', '>=', now()))->count(),
            'overdue'   => Invoice::whereNotIn('status', ['Paid', 'Cancelled'])->where('due_date', '<', now())->count(),
            'cancelled' => Invoice::where('status', 'Cancelled')->count(),

            'paid_total'    => (float) Invoice::where('status', 'Paid')->sum('grand_total'),
            'unpaid_total'  => (float) Invoice::whereIn('status', ['Unpaid', 'Draft'])->sum('grand_total'),
            'overdue_total' => (float) Invoice::whereNotIn('status', ['Paid', 'Cancelled'])->where('due_date', '<', now())->sum('grand_total'),
        ];

        // ── 9. Royalty Report ──
        $royaltyStats = [
            'pending'          => Royalty::where('status', 'Pending')->count(),
            'waiting_approval' => Royalty::where('status', 'Waiting Approval')->count(),
            'paid'             => Royalty::where('status', 'Paid')->count(),
            'cancelled'        => Royalty::where('status', 'Cancelled')->count(),

            'gross_total' => (float) Royalty::sum('gross_amount'),
            'fee_total'   => (float) Royalty::sum('platform_fee'),
            'net_total'   => (float) Royalty::sum('net_amount'),
            'amount_total'=> (float) Royalty::sum('royalty_amount'),
        ];

        // ── 10. Dynamic Business Insights (Section 9) ──
        $topComposerObj = Composer::withSum('royalties', 'gross_amount')->orderByDesc('royalties_sum_gross_amount')->first();
        $topAssetObj    = SongAsset::withSum('royalties', 'gross_amount')->orderByDesc('royalties_sum_gross_amount')->first();

        $bestPlatformRow = Royalty::select('platform', DB::raw('SUM(gross_amount) as total_gross'))
            ->groupBy('platform')
            ->orderByDesc('total_gross')
            ->first();

        $highestMonthRow = Royalty::select(DB::raw("DATE_FORMAT(earned_date, '%Y-%m') as month_year"), DB::raw('SUM(royalty_amount) as total_royalty'))
            ->groupBy('month_year')
            ->orderByDesc('total_royalty')
            ->first();

        $mostActiveContractRow = Contract::select('contract_type', DB::raw('count(*) as count'))
            ->groupBy('contract_type')
            ->orderByDesc('count')
            ->first();

        $insights = [
            'top_composer' => [
                'name'  => $topComposerObj?->full_name ?? '-',
                'value' => format_rupiah($topComposerObj?->royalties_sum_gross_amount ?? 0),
            ],
            'top_asset' => [
                'name'  => $topAssetObj?->title ?? '-',
                'value' => format_rupiah($topAssetObj?->royalties_sum_gross_amount ?? 0),
            ],
            'best_platform' => [
                'name'  => $bestPlatformRow?->platform ?? '-',
                'value' => format_rupiah($bestPlatformRow?->total_gross ?? 0),
            ],
            'highest_month' => [
                'name'  => $highestMonthRow?->month_year ? format_indonesian_date(Carbon::parse($highestMonthRow->month_year . '-01'), 'F Y') : '-',
                'value' => format_rupiah($highestMonthRow?->total_royalty ?? 0),
            ],
            'top_contract_type' => [
                'name'  => $mostActiveContractRow?->contract_type ?? '-',
                'value' => ($mostActiveContractRow?->count ?? 0) . ' Kontrak',
            ],
        ];

        // Filter options
        $composers     = Composer::active()->orderBy('full_name')->get();
        $platforms     = ['Spotify', 'Apple Music', 'YouTube', 'TikTok', 'Joox', 'Other'];
        $contractTypes = Contract::contractTypeOptions();
        $invoiceStatuses = Invoice::statusOptions();
        $royaltyStatuses = Royalty::statusOptions();

        ActivityLog::record('Royalty', 'Create', "Melihat Executive Reporting Center & Analytics");

        return view('reports.index', compact(
            'execSummary',
            'revenueReport',
            'revenueTrendChart',
            'topComposers',
            'topAssets',
            'contractStats',
            'latestContractsList',
            'invoiceStats',
            'royaltyStats',
            'insights',
            'composers',
            'platforms',
            'contractTypes',
            'invoiceStatuses',
            'royaltyStatuses'
        ));
    }

    /**
     * Export Executive Reports to PDF (Executive Summary, Composer Report, Asset Report, Contract, Invoice, Royalty, Annual, Custom).
     */
    public function exportPdf(Request $request): Response
    {
        $reportType = strtolower($request->input('type', 'executive'));

        $generatedAt = format_indonesian_date(now(), 'd F Y') . ' ' . now()->format('H:i');
        $monthName   = now()->format('F-Y');

        $data = [
            'generatedAt' => $generatedAt,
            'reportType'  => ucfirst($reportType),
            'adminName'   => 'Finance & Executive Management',
        ];

        $viewName = 'reports.pdf_executive';
        $filename = 'Executive-Report-' . $monthName . '.pdf';

        switch ($reportType) {
            case 'composer':
                $data['composers'] = Composer::withCount(['songAssets', 'contracts'])
                    ->withSum('royalties as total_gross', 'gross_amount')
                    ->withSum('royalties as total_royalty', 'royalty_amount')
                    ->orderByDesc('total_royalty')->get();
                $viewName = 'reports.pdf_composer';
                $filename = 'Composer-Performance-' . $monthName . '.pdf';
                break;

            case 'asset':
                $data['assets'] = SongAsset::with('composer')
                    ->withSum('royalties as total_gross', 'gross_amount')
                    ->withSum('royalties as total_royalty', 'royalty_amount')
                    ->orderByDesc('total_royalty')->get();
                $viewName = 'reports.pdf_asset';
                $filename = 'Asset-Performance-' . $monthName . '.pdf';
                break;

            case 'contract':
                $data['contracts'] = Contract::with(['composer', 'songAsset'])->get();
                $data['stats'] = [
                    'total'   => Contract::count(),
                    'active'  => Contract::where('status', 'Active')->count(),
                    'expired' => Contract::where('status', 'Expired')->count(),
                    'draft'   => Contract::where('status', 'Draft')->count(),
                ];
                $viewName = 'reports.pdf_contract';
                $filename = 'Contract-Report-' . $monthName . '.pdf';
                break;

            case 'invoice':
                $data['invoices'] = Invoice::with('composer')->get();
                $data['stats'] = [
                    'total' => Invoice::count(),
                    'paid'  => Invoice::where('status', 'Paid')->count(),
                    'unpaid'=> Invoice::where('status', 'Unpaid')->count(),
                ];
                $viewName = 'reports.pdf_invoice';
                $filename = 'Invoice-Report-' . $monthName . '.pdf';
                break;

            case 'royalty':
                $data['royalties'] = Royalty::with(['composer', 'songAsset'])->get();
                $data['stats'] = [
                    'total'        => Royalty::count(),
                    'total_amount' => Royalty::sum('royalty_amount'),
                ];
                $viewName = 'reports.pdf_royalty';
                $filename = 'Royalty-Report-' . $monthName . '.pdf';
                break;

            case 'annual':
                $data['year'] = now()->year;
                $data['execSummary'] = [
                    'total_composers' => Composer::count(),
                    'total_assets'    => SongAsset::count(),
                    'total_contracts' => Contract::count(),
                    'total_revenue'   => Royalty::sum('gross_amount'),
                    'total_royalty'   => Royalty::sum('royalty_amount'),
                ];
                $viewName = 'reports.pdf_annual';
                $filename = 'Annual-Report-' . now()->year . '.pdf';
                break;

            case 'custom':
                $data['filtersText'] = "Filtered Report (" . format_indonesian_date(now(), 'd F Y') . ")";
                $data['royalties']   = Royalty::with(['composer', 'songAsset'])->take(50)->get();
                $viewName = 'reports.pdf_custom';
                $filename = 'Custom-Report-' . $monthName . '.pdf';
                break;

            default:
                $data['execSummary'] = [
                    'total_composers' => Composer::count(),
                    'total_assets'    => SongAsset::count(),
                    'total_contracts' => Contract::count(),
                    'total_invoices'  => Invoice::count(),
                    'total_royalties' => Royalty::count(),
                    'total_revenue'   => Royalty::sum('gross_amount'),
                    'total_paid'      => Royalty::where('status', 'Paid')->sum('royalty_amount'),
                    'pending_royalty' => Royalty::where('status', 'Pending')->sum('royalty_amount'),
                ];
                $viewName = 'reports.pdf_executive';
                $filename = 'Executive-Report-' . $monthName . '.pdf';
                break;
        }

        $pdf = Pdf::loadView($viewName, $data)->setPaper('a4', 'portrait');
        $output = $pdf->output();

        $dispositionType = ($request->input('download') === '1') ? 'attachment' : 'inline';

        ActivityLog::record('Royalty', 'Export PDF', "Export Laporan PDF {$filename}");

        return response($output, 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => $dispositionType . '; filename="' . $filename . '"; filename*=UTF-8\'\'' . rawurlencode($filename),
            'Content-Length'      => strlen($output),
            'Cache-Control'       => 'private, max-age=0, must-revalidate',
            'Pragma'              => 'public',
            'Accept-Ranges'       => 'bytes',
        ]);
    }
}
