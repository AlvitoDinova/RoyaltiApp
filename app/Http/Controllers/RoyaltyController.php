<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRoyaltyRequest;
use App\Http\Requests\UpdateRoyaltyRequest;
use App\Models\Composer;
use App\Models\Contract;
use App\Models\Invoice;
use App\Models\Royalty;
use App\Models\SongAsset;
use App\Models\ActivityLog;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class RoyaltyController extends Controller
{
    /**
     * Display royalties index with summary cards, search, filter, sort, pagination.
     */
    public function index(Request $request): View
    {
        $stats = [
            'total'            => Royalty::count(),
            'pending'          => Royalty::where('status', 'Pending')->count(),
            'waiting_approval' => Royalty::where('status', 'Waiting Approval')->count(),
            'paid'             => Royalty::where('status', 'Paid')->count(),
            'cancelled'        => Royalty::where('status', 'Cancelled')->count(),
        ];

        $royalties = Royalty::with(['composer', 'songAsset', 'contract', 'invoice'])
            ->search($request->input('search'))
            ->filter($request->only(['composer_id', 'song_asset_id', 'status', 'period_start', 'period_end']))
            ->sorted($request->input('sort_by'), $request->input('sort_dir'))
            ->paginate(10)
            ->withQueryString();

        $composers = Composer::active()->orderBy('full_name')->get();
        $assets    = SongAsset::orderBy('title')->get();
        $statuses  = Royalty::statusOptions();

        return view('royalties.index', compact('royalties', 'stats', 'composers', 'assets', 'statuses'));
    }

    /**
     * Show form for creating a new royalty.
     */
    public function create(): View
    {
        $composers = Composer::active()->orderBy('full_name')->get();
        $statuses  = Royalty::statusOptions();

        $year      = now()->year;
        $latestId  = Royalty::withTrashed()->max('id') ?? 0;
        $suggestedNumber = sprintf('ROY-%d-%04d', $year, $latestId + 1);

        return view('royalties.create', compact('composers', 'statuses', 'suggestedNumber'));
    }

    /**
     * Store a newly created royalty.
     */
    public function store(StoreRoyaltyRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        // Auto-calculations are handled by model boot()
        $royalty = Royalty::create($validated);
        ActivityLog::record('Royalty', 'Create', "Menambahkan royalti baru: {$royalty->royalty_number}");

        return redirect()->route('royalties.index')
            ->with('toast', [
                'title'   => 'Berhasil',
                'message' => 'Data royalti baru berhasil ditambahkan.',
                'variant' => 'success',
            ]);
    }

    /**
     * Display single royalty detail.
     */
    public function show(Royalty $royalty): View
    {
        $royalty->load(['composer', 'songAsset', 'contract', 'invoice']);
        return view('royalties.show', compact('royalty'));
    }

    /**
     * Show form for editing a royalty.
     */
    public function edit(Royalty $royalty): View
    {
        $royalty->load(['composer', 'songAsset', 'contract', 'invoice']);

        $composers = Composer::active()->orderBy('full_name')->get();
        $assets    = SongAsset::where('composer_id', $royalty->composer_id)->orderBy('title')->get();
        $contracts = Contract::where('composer_id', $royalty->composer_id)->orderBy('contract_number')->get();
        $invoices  = Invoice::where('composer_id', $royalty->composer_id)->orderBy('invoice_number')->get();
        $statuses  = Royalty::statusOptions();

        return view('royalties.edit', compact('royalty', 'composers', 'assets', 'contracts', 'invoices', 'statuses'));
    }

    /**
     * Update an existing royalty.
     */
    public function update(UpdateRoyaltyRequest $request, Royalty $royalty): RedirectResponse
    {
        $validated = $request->validated();

        // Auto-calculations handled by model boot()
        $royalty->update($validated);
        ActivityLog::record('Royalty', 'Update', "Memperbarui data royalti: {$royalty->royalty_number}");

        return redirect()->route('royalties.show', $royalty->id)
            ->with('toast', [
                'title'   => 'Berhasil',
                'message' => 'Data royalti berhasil diperbarui.',
                'variant' => 'success',
            ]);
    }

    /**
     * Soft delete a royalty.
     */
    public function destroy(Royalty $royalty): RedirectResponse
    {
        $num = $royalty->royalty_number;
        $royalty->delete();
        ActivityLog::record('Royalty', 'Delete', "Menghapus (soft delete) royalti: {$num}");

        return redirect()->route('royalties.index')
            ->with('toast', [
                'title'   => 'Berhasil',
                'message' => 'Royalti dipindahkan ke tempat sampah.',
                'variant' => 'warning',
            ]);
    }

    /**
     * Display soft deleted royalties.
     */
    public function trash(): View
    {
        $trashedRoyalties = Royalty::onlyTrashed()
            ->with(['composer', 'songAsset'])
            ->orderBy('deleted_at', 'desc')
            ->paginate(10);

        return view('royalties.trash', compact('trashedRoyalties'));
    }

    /**
     * Restore soft deleted royalty.
     */
    public function restore(int $id): RedirectResponse
    {
        $royalty = Royalty::onlyTrashed()->findOrFail($id);
        $royalty->restore();
        ActivityLog::record('Royalty', 'Restore', "Memulihkan royalti: {$royalty->royalty_number}");

        return redirect()->route('royalties.trash')
            ->with('toast', [
                'title'   => 'Berhasil',
                'message' => 'Royalti berhasil dipulihkan.',
                'variant' => 'success',
            ]);
    }

    /**
     * Permanently delete a royalty.
     */
    public function forceDelete(int $id): RedirectResponse
    {
        $royalty = Royalty::onlyTrashed()->findOrFail($id);
        $num = $royalty->royalty_number;
        $royalty->forceDelete();
        ActivityLog::record('Royalty', 'Delete', "Menghapus permanen royalti: {$num}");

        return redirect()->route('royalties.trash')
            ->with('toast', [
                'title'   => 'Berhasil',
                'message' => 'Royalti berhasil dihapus permanen.',
                'variant' => 'danger',
            ]);
    }

    /**
     * Export all/filtered royalties report as PDF.
     */
    public function exportPdf(Request $request): Response
    {
        $query = Royalty::with(['composer', 'songAsset', 'contract', 'invoice'])
            ->search($request->input('search'))
            ->filter($request->only(['composer_id', 'song_asset_id', 'status', 'period_start', 'period_end']));

        $royalties = $query->sorted($request->input('sort_by'), $request->input('sort_dir'))->get();

        $stats = [
            'total'            => $royalties->count(),
            'pending'          => $royalties->where('status', 'Pending')->count(),
            'waiting_approval' => $royalties->where('status', 'Waiting Approval')->count(),
            'paid'             => $royalties->where('status', 'Paid')->count(),
            'cancelled'        => $royalties->where('status', 'Cancelled')->count(),
            'total_amount'     => $royalties->sum('royalty_amount'),
        ];

        $appliedFilters = [];
        if ($request->filled('composer_id')) {
            $comp = Composer::find($request->input('composer_id'));
            if ($comp) $appliedFilters[] = "Composer: {$comp->full_name}";
        }
        if ($request->filled('status')) {
            $appliedFilters[] = "Status: " . $request->input('status');
        }
        if ($request->filled('period_start') || $request->filled('period_end')) {
            $sd = $request->filled('period_start') ? format_indonesian_date($request->input('period_start'), 'd M Y') : 'Awal';
            $ed = $request->filled('period_end')   ? format_indonesian_date($request->input('period_end'), 'd M Y') : 'Akhir';
            $appliedFilters[] = "Periode: {$sd} s/d {$ed}";
        }

        $appliedFiltersText = implode(' | ', $appliedFilters);
        $generatedAt = format_indonesian_date(now(), 'd F Y') . ' ' . now()->format('H:i');

        $pdf = Pdf::loadView('royalties.pdf_report', compact(
            'royalties', 'stats', 'appliedFiltersText', 'generatedAt'
        ))->setPaper('a4', 'landscape');

        $filename = 'Royalty-Report-' . now()->format('F-Y') . '.pdf';
        $output   = $pdf->output();

        $dispositionType = ($request->input('download') === '1' || $request->input('action') === 'download') ? 'attachment' : 'inline';

        ActivityLog::record('Royalty', 'Export PDF', "Export laporan PDF seluruh royalti ({$royalties->count()} record)");

        return response($output, 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => $dispositionType . '; filename="' . $filename . '"; filename*=UTF-8\'\'' . rawurlencode($filename),
            'Content-Length'      => strlen($output),
            'Cache-Control'       => 'private, max-age=0, must-revalidate',
            'Pragma'              => 'public',
            'Accept-Ranges'       => 'bytes',
        ]);
    }

    /**
     * Download / Stream individual Royalty PDF document.
     */
    public function downloadSinglePdf(int $id, Request $request): Response
    {
        $royalty = Royalty::with(['composer', 'songAsset', 'contract', 'invoice'])->findOrFail($id);

        $pdf = Pdf::loadView('royalties.single_pdf', compact('royalty'))
            ->setPaper('a4', 'portrait');

        $cleanNumber = str_replace(['/', '\\', ' '], '-', $royalty->royalty_number);
        $filename = 'Royalty-' . $cleanNumber . '.pdf';
        $output   = $pdf->output();

        $dispositionType = ($request->input('download') === '1' || $request->input('action') === 'download') ? 'attachment' : 'inline';

        ActivityLog::record('Royalty', 'Download PDF', "Download PDF individual royalti: {$royalty->royalty_number}");

        return response($output, 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => $dispositionType . '; filename="' . $filename . '"; filename*=UTF-8\'\'' . rawurlencode($filename),
            'Content-Length'      => strlen($output),
            'Cache-Control'       => 'private, max-age=0, must-revalidate',
            'Pragma'              => 'public',
            'Accept-Ranges'       => 'bytes',
        ]);
    }

    /**
     * AJAX: Return assets for a specific composer.
     */
    public function getAssetsByComposer(int $composerId): JsonResponse
    {
        $assets = SongAsset::where('composer_id', $composerId)
            ->orderBy('title')
            ->get(['id', 'asset_code', 'title']);

        return response()->json($assets);
    }

    /**
     * AJAX: Return contracts for a specific composer.
     */
    public function getContractsByComposer(int $composerId): JsonResponse
    {
        $contracts = Contract::where('composer_id', $composerId)
            ->orderBy('contract_number')
            ->get(['id', 'contract_number', 'contract_type', 'royalty_percentage']);

        return response()->json($contracts);
    }

    /**
     * AJAX: Return invoices for a specific composer.
     */
    public function getInvoicesByComposer(int $composerId): JsonResponse
    {
        $invoices = Invoice::where('composer_id', $composerId)
            ->orderBy('invoice_number')
            ->get(['id', 'invoice_number', 'status', 'grand_total']);

        return response()->json($invoices);
    }
}
