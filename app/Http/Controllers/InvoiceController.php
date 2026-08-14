<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInvoiceRequest;
use App\Http\Requests\UpdateInvoiceRequest;
use App\Models\Composer;
use App\Models\Contract;
use App\Models\Invoice;
use App\Models\ActivityLog;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class InvoiceController extends Controller
{
    /**
     * Display invoices index page with summary cards, filters, sorting, and pagination.
     */
    public function index(Request $request): View
    {
        $stats = [
            'total'     => Invoice::count(),
            'draft'     => Invoice::where('status', 'Draft')->count(),
            'unpaid'    => Invoice::where('status', 'Unpaid')->count(),
            'paid'      => Invoice::where('status', 'Paid')->count(),
            'cancelled' => Invoice::where('status', 'Cancelled')->count(),
        ];

        $invoices = Invoice::with(['composer', 'contract'])
            ->search($request->input('search'))
            ->filter($request->only(['composer_id', 'status', 'issue_start', 'issue_end', 'due_start', 'due_end']))
            ->sorted($request->input('sort_by'), $request->input('sort_dir'))
            ->paginate(10)
            ->withQueryString();

        $composers = Composer::active()->orderBy('full_name')->get();
        $statuses  = Invoice::statusOptions();

        return view('invoices.index', compact('invoices', 'stats', 'composers', 'statuses'));
    }

    /**
     * Show form for creating a new invoice.
     */
    public function create(): View
    {
        $composers = Composer::active()->orderBy('full_name')->get();
        $contracts = Contract::active()->with('composer')->orderBy('contract_number')->get();
        $statuses  = Invoice::statusOptions();

        $year = now()->year;
        $latestId = Invoice::withTrashed()->max('id') ?? 0;
        $suggestedNumber = sprintf('INV-%d-%04d', $year, $latestId + 1);

        return view('invoices.create', compact('composers', 'contracts', 'statuses', 'suggestedNumber'));
    }

    /**
     * Store a newly created invoice.
     */
    public function store(StoreInvoiceRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['created_by'] = 'Admin';
        $validated['updated_by'] = 'Admin';

        // Ensure calculations
        $amount = (float) ($validated['amount'] ?? 0);
        $ppn    = (float) ($validated['ppn'] ?? 0);
        $pph    = (float) ($validated['pph'] ?? 0);
        $validated['grand_total'] = max(0, $amount + $ppn - $pph);

        $invoice = Invoice::create($validated);
        ActivityLog::record('Invoice', 'Create', "Menambahkan invoice baru: {$invoice->invoice_number}");

        return redirect()->route('invoices.index')
            ->with('toast', [
                'title'   => 'Berhasil',
                'message' => 'Invoice baru berhasil dibuat.',
                'variant' => 'success',
            ]);
    }

    /**
     * Display single invoice detail page.
     */
    public function show(Invoice $invoice): View
    {
        $invoice->load(['composer', 'contract.songAsset']);
        return view('invoices.show', compact('invoice'));
    }

    /**
     * Show form for editing an invoice.
     */
    public function edit(Invoice $invoice): View
    {
        $invoice->load(['composer', 'contract']);

        $composers = Composer::active()->orderBy('full_name')->get();
        $contracts = Contract::where('composer_id', $invoice->composer_id)
            ->orderBy('contract_number')
            ->get();
        $statuses  = Invoice::statusOptions();

        return view('invoices.edit', compact('invoice', 'composers', 'contracts', 'statuses'));
    }

    /**
     * Update an existing invoice.
     */
    public function update(UpdateInvoiceRequest $request, Invoice $invoice): RedirectResponse
    {
        $validated = $request->validated();
        $validated['updated_by'] = 'Admin';

        $amount = (float) ($validated['amount'] ?? 0);
        $ppn    = (float) ($validated['ppn'] ?? 0);
        $pph    = (float) ($validated['pph'] ?? 0);
        $validated['grand_total'] = max(0, $amount + $ppn - $pph);

        $invoice->update($validated);
        ActivityLog::record('Invoice', 'Update', "Memperbarui data invoice: {$invoice->invoice_number}");

        return redirect()->route('invoices.show', $invoice->id)
            ->with('toast', [
                'title'   => 'Berhasil',
                'message' => 'Data invoice berhasil diperbarui.',
                'variant' => 'success',
            ]);
    }

    /**
     * Soft delete an invoice.
     */
    public function destroy(Invoice $invoice): RedirectResponse
    {
        $num = $invoice->invoice_number;
        $invoice->delete();
        ActivityLog::record('Invoice', 'Delete', "Menghapus (soft delete) invoice: {$num}");

        return redirect()->route('invoices.index')
            ->with('toast', [
                'title'   => 'Berhasil',
                'message' => 'Invoice dipindahkan ke tempat sampah.',
                'variant' => 'warning',
            ]);
    }

    /**
     * Display soft deleted invoices.
     */
    public function trash(): View
    {
        $trashedInvoices = Invoice::onlyTrashed()
            ->with(['composer', 'contract'])
            ->orderBy('deleted_at', 'desc')
            ->paginate(10);

        return view('invoices.trash', compact('trashedInvoices'));
    }

    /**
     * Restore soft deleted invoice.
     */
    public function restore(int $id): RedirectResponse
    {
        $invoice = Invoice::onlyTrashed()->findOrFail($id);
        $invoice->restore();
        ActivityLog::record('Invoice', 'Restore', "Memulihkan invoice: {$invoice->invoice_number}");

        return redirect()->route('invoices.trash')
            ->with('toast', [
                'title'   => 'Berhasil',
                'message' => 'Invoice berhasil dipulihkan.',
                'variant' => 'success',
            ]);
    }

    /**
     * Permanently delete an invoice.
     */
    public function forceDelete(int $id): RedirectResponse
    {
        $invoice = Invoice::onlyTrashed()->findOrFail($id);
        $num = $invoice->invoice_number;
        $invoice->forceDelete();
        ActivityLog::record('Invoice', 'Delete', "Menghapus permanen invoice: {$num}");

        return redirect()->route('invoices.trash')
            ->with('toast', [
                'title'   => 'Berhasil',
                'message' => 'Invoice berhasil dihapus permanen.',
                'variant' => 'danger',
            ]);
    }

    /**
     * Export all/filtered invoices report as PDF.
     */
    public function exportPdf(Request $request): Response
    {
        $query = Invoice::with(['composer', 'contract'])
            ->search($request->input('search'))
            ->filter($request->only(['composer_id', 'status', 'issue_start', 'issue_end', 'due_start', 'due_end']));

        $invoices = $query->sorted($request->input('sort_by'), $request->input('sort_dir'))->get();

        $stats = [
            'total'     => $invoices->count(),
            'draft'     => $invoices->where('status', 'Draft')->count(),
            'unpaid'    => $invoices->where('status', 'Unpaid')->count(),
            'paid'      => $invoices->where('status', 'Paid')->count(),
            'cancelled' => $invoices->where('status', 'Cancelled')->count(),
        ];

        $appliedFilters = [];
        if ($request->filled('composer_id')) {
            $comp = Composer::find($request->input('composer_id'));
            if ($comp) $appliedFilters[] = "Composer: {$comp->full_name}";
        }
        if ($request->filled('status')) {
            $appliedFilters[] = "Status: " . $request->input('status');
        }
        if ($request->filled('issue_start') || $request->filled('issue_end')) {
            $sd = $request->filled('issue_start') ? format_indonesian_date($request->input('issue_start'), 'd M Y') : 'Awal';
            $ed = $request->filled('issue_end')   ? format_indonesian_date($request->input('issue_end'), 'd M Y') : 'Akhir';
            $appliedFilters[] = "Periode Invoice: {$sd} s/d {$ed}";
        }

        $appliedFiltersText = implode(' | ', $appliedFilters);
        $generatedAt = format_indonesian_date(now(), 'd F Y') . ' ' . now()->format('H:i');
        $adminName   = 'Admin User';

        $pdf = Pdf::loadView('invoices.pdf_report', compact(
            'invoices', 'stats', 'appliedFiltersText', 'generatedAt', 'adminName'
        ))->setPaper('a4', 'portrait');

        // File name format: Invoice-Report-August-2026.pdf
        $filename = 'Invoice-Report-' . now()->format('F-Y') . '.pdf';
        $output   = $pdf->output();

        $dispositionType = ($request->input('download') === '1' || $request->input('action') === 'download') ? 'attachment' : 'inline';

        ActivityLog::record('Invoice', 'Export PDF', "Export laporan PDF seluruh invoice ({$invoices->count()} record)");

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
     * Download / Stream individual Invoice PDF document.
     */
    public function downloadSinglePdf(int $id, Request $request): Response
    {
        $invoice = Invoice::with(['composer', 'contract.songAsset'])->findOrFail($id);

        $pdf = Pdf::loadView('invoices.single_pdf', compact('invoice'))
            ->setPaper('a4', 'portrait');

        // File name format: Invoice-INV-2026-0001.pdf
        $cleanNumber = str_replace(['/', '\\', ' '], '-', $invoice->invoice_number);
        $filename = 'Invoice-' . $cleanNumber . '.pdf';
        $output   = $pdf->output();

        $dispositionType = ($request->input('download') === '1' || $request->input('action') === 'download') ? 'attachment' : 'inline';

        ActivityLog::record('Invoice', 'Download PDF', "Download PDF individual invoice: {$invoice->invoice_number}");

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
     * AJAX endpoint: return active contracts for a specific composer.
     */
    public function getContractsByComposer(int $composerId): JsonResponse
    {
        $contracts = Contract::where('composer_id', $composerId)
            ->orderBy('contract_number')
            ->get(['id', 'contract_number', 'contract_type', 'royalty_percentage']);

        return response()->json($contracts);
    }
}
