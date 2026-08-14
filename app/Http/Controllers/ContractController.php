<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContractRequest;
use App\Http\Requests\UpdateContractRequest;
use App\Models\Composer;
use App\Models\Contract;
use App\Models\SongAsset;
use App\Models\ActivityLog;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ContractController extends Controller
{
    /**
     * Index with mini dashboard stats, search, filter, sort, pagination.
     */
    public function index(Request $request): View
    {
        $stats = [
            'total'      => Contract::count(),
            'active'     => Contract::where('status', 'Active')->count(),
            'expired'    => Contract::where('status', 'Expired')->count(),
            'draft'      => Contract::where('status', 'Draft')->count(),
        ];

        $query = Contract::with(['composer', 'songAsset'])
            ->search($request->input('search'))
            ->filter($request->only(['composer_id', 'contract_type', 'status']));

        if ($request->filled('start_date')) {
            $query->whereDate('start_date', '>=', $request->input('start_date'));
        }
        if ($request->filled('end_date')) {
            $query->whereDate('start_date', '<=', $request->input('end_date'));
        }

        $contracts = $query->sorted($request->input('sort_by'), $request->input('sort_dir'))
            ->paginate(10)
            ->withQueryString();

        $composers     = Composer::active()->orderBy('full_name')->get();
        $contractTypes = Contract::contractTypeOptions();

        return view('contracts.index', compact('contracts', 'stats', 'composers', 'contractTypes'));
    }

    /**
     * Create form.
     */
    public function create(): View
    {
        $composers     = Composer::active()->orderBy('full_name')->get();
        $contractTypes = Contract::contractTypeOptions();
        $statuses      = Contract::statusOptions();

        // Pre-generate a suggested contract number
        $year    = now()->year;
        $count   = Contract::withTrashed()->whereYear('created_at', $year)->count() + 1;
        $suggestedNumber = sprintf('CTR-%d-%03d', $year, $count);

        return view('contracts.create', compact('composers', 'contractTypes', 'statuses', 'suggestedNumber'));
    }

    /**
     * Store a new contract.
     */
    public function store(StoreContractRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['created_by'] = 'Admin';
        $validated['updated_by'] = 'Admin';

        $contract = Contract::create($validated);
        ActivityLog::record('Contract', 'Create', "Menambahkan kontrak baru: {$contract->contract_number}");

        return redirect()->route('contracts.index')
            ->with('toast', [
                'title'   => 'Berhasil',
                'message' => 'Kontrak baru berhasil dibuat.',
                'variant' => 'success',
            ]);
    }

    /**
     * Show contract detail.
     */
    public function show(Contract $contract): View
    {
        $contract->load(['composer', 'songAsset']);
        return view('contracts.show', compact('contract'));
    }

    /**
     * Edit form.
     */
    public function edit(Contract $contract): View
    {
        $contract->load(['composer', 'songAsset']);

        $composers     = Composer::active()->orderBy('full_name')->get();
        $contractTypes = Contract::contractTypeOptions();
        $statuses      = Contract::statusOptions();

        // Assets for the currently selected composer
        $assets = SongAsset::where('composer_id', $contract->composer_id)
            ->where('status', 'Active')
            ->orderBy('title')
            ->get();

        return view('contracts.edit', compact('contract', 'composers', 'contractTypes', 'statuses', 'assets'));
    }

    /**
     * Update a contract.
     */
    public function update(UpdateContractRequest $request, Contract $contract): RedirectResponse
    {
        $validated = $request->validated();
        $validated['updated_by'] = 'Admin';

        $contract->update($validated);
        ActivityLog::record('Contract', 'Update', "Memperbarui data kontrak: {$contract->contract_number}");

        return redirect()->route('contracts.show', $contract->id)
            ->with('toast', [
                'title'   => 'Berhasil',
                'message' => 'Data kontrak berhasil diperbarui.',
                'variant' => 'success',
            ]);
    }

    /**
     * Soft delete.
     */
    public function destroy(Contract $contract): RedirectResponse
    {
        $number = $contract->contract_number;
        $contract->delete();
        ActivityLog::record('Contract', 'Delete', "Menghapus (soft delete) kontrak: {$number}");

        return redirect()->route('contracts.index')
            ->with('toast', [
                'title'   => 'Berhasil',
                'message' => 'Kontrak berhasil dipindahkan ke tempat sampah.',
                'variant' => 'warning',
            ]);
    }

    /**
     * Trash page.
     */
    public function trash(): View
    {
        $trashedContracts = Contract::onlyTrashed()
            ->with(['composer', 'songAsset'])
            ->orderBy('deleted_at', 'desc')
            ->paginate(10);

        return view('contracts.trash', compact('trashedContracts'));
    }

    /**
     * Restore a soft-deleted contract.
     */
    public function restore(int $id): RedirectResponse
    {
        $contract = Contract::onlyTrashed()->findOrFail($id);
        $contract->restore();
        ActivityLog::record('Contract', 'Restore', "Memulihkan kontrak: {$contract->contract_number}");

        return redirect()->route('contracts.trash')
            ->with('toast', [
                'title'   => 'Berhasil',
                'message' => 'Kontrak berhasil dipulihkan.',
                'variant' => 'success',
            ]);
    }

    /**
     * Permanently delete.
     */
    public function forceDelete(int $id): RedirectResponse
    {
        $contract = Contract::onlyTrashed()->findOrFail($id);
        $number = $contract->contract_number;
        $contract->forceDelete();
        ActivityLog::record('Contract', 'Delete', "Menghapus permanen kontrak: {$number}");

        return redirect()->route('contracts.trash')
            ->with('toast', [
                'title'   => 'Berhasil',
                'message' => 'Kontrak berhasil dihapus permanen.',
                'variant' => 'danger',
            ]);
    }

    /**
     * AJAX endpoint: return assets belonging to a specific composer.
     * Used by the create/edit form dynamic asset dropdown.
     */
    public function getAssetsByComposer(int $composerId): JsonResponse
    {
        $assets = SongAsset::where('composer_id', $composerId)
            ->where('status', 'Active')
            ->orderBy('title')
            ->get(['id', 'title', 'asset_code', 'genre']);

        return response()->json($assets);
    }

    /**
     * Export contracts report as PDF with applied filters (Date Range, Composer, Status, Type).
     */
    public function exportPdf(Request $request): Response
    {
        $query = Contract::with(['composer', 'songAsset'])
            ->search($request->input('search'))
            ->filter($request->only(['composer_id', 'contract_type', 'status']));

        // Apply Date Range filter if present
        if ($request->filled('start_date')) {
            $query->whereDate('start_date', '>=', $request->input('start_date'));
        }
        if ($request->filled('end_date')) {
            $query->whereDate('end_date', '<=', $request->input('end_date'));
        }

        $contracts = $query->sorted($request->input('sort_by'), $request->input('sort_dir'))->get();

        // Calculate summary stats for the filtered dataset
        $stats = [
            'total'   => $contracts->count(),
            'active'  => $contracts->where('status', 'Active')->count(),
            'expired' => $contracts->where('status', 'Expired')->count(),
            'draft'   => $contracts->where('status', 'Draft')->count(),
        ];

        // Format applied filters text for PDF banner
        $appliedFilters = [];
        if ($request->filled('start_date') || $request->filled('end_date')) {
            $sd = $request->filled('start_date') ? format_indonesian_date($request->input('start_date'), 'd M Y') : 'Awal';
            $ed = $request->filled('end_date')   ? format_indonesian_date($request->input('end_date'), 'd M Y') : 'Akhir';
            $appliedFilters[] = "Periode: {$sd} s/d {$ed}";
        }
        if ($request->filled('composer_id')) {
            $composer = Composer::find($request->input('composer_id'));
            if ($composer) {
                $appliedFilters[] = "Composer: {$composer->full_name}";
            }
        }
        if ($request->filled('contract_type')) {
            $appliedFilters[] = "Tipe: " . $request->input('contract_type');
        }
        if ($request->filled('status')) {
            $appliedFilters[] = "Status: " . $request->input('status');
        }

        $appliedFiltersText = implode(' | ', $appliedFilters);
        $generatedAt = format_indonesian_date(now(), 'd F Y') . ' ' . now()->format('H:i');
        $adminName   = 'Admin User';

        $pdf = Pdf::loadView('contracts.pdf_report', compact(
            'contracts', 'stats', 'appliedFiltersText', 'generatedAt', 'adminName'
        ))->setPaper('a4', 'portrait');

        // Export All Contracts Filename: Contract-Report-August-2026.pdf (English month + year)
        $filename = 'Contract-Report-' . now()->format('F-Y') . '.pdf';
        $output   = $pdf->output();

        $dispositionType = ($request->input('download') === '1' || $request->input('action') === 'download') ? 'attachment' : 'inline';

        ActivityLog::record('Contract', 'Export PDF', "Export laporan PDF seluruh data kontrak ({$contracts->count()} record)");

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
     * Generate & stream an individual contract PDF document.
     */
    public function downloadSinglePdf(int $id, Request $request): Response
    {
        $contract = Contract::with(['composer', 'songAsset'])->findOrFail($id);

        $pdf = Pdf::loadView('contracts.single_pdf', compact('contract'))
            ->setPaper('a4', 'portrait');

        $cleanNumber = str_replace(['/', '\\', ' '], '-', $contract->contract_number);
        $filename = 'Contract-' . $cleanNumber . '.pdf';
        $output   = $pdf->output();

        $dispositionType = ($request->input('download') === '1' || $request->input('action') === 'download') ? 'attachment' : 'inline';

        ActivityLog::record('Contract', 'Download PDF', "Download PDF individual kontrak: {$contract->contract_number}");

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





