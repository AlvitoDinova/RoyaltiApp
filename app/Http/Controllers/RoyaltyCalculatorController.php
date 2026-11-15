<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRoyaltySimulationRequest;
use App\Models\ActivityLog;
use App\Models\Composer;
use App\Models\Contract;
use App\Models\Royalty;
use App\Models\RoyaltySimulation;
use App\Models\SongAsset;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RoyaltyCalculatorController extends Controller
{
    /**
     * Display Royalty Calculator page & simulation history.
     */
    public function index(Request $request): View
    {
        $composers     = Composer::active()->orderBy('full_name')->get();
        $platformFees  = RoyaltySimulation::platformDefaultFees();

        $simulations = RoyaltySimulation::with(['composer', 'songAsset', 'contract'])
            ->search($request->input('search'))
            ->filter($request->only(['composer_id', 'platform', 'date_start', 'date_end']))
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        $selectedSimulation = null;
        if ($request->filled('open_id')) {
            $selectedSimulation = RoyaltySimulation::with(['composer', 'songAsset', 'contract'])->find($request->input('open_id'));
        }

        return view('calculator.index', compact('composers', 'platformFees', 'simulations', 'selectedSimulation'));
    }

    /**
     * Save simulation entry.
     */
    public function store(StoreRoyaltySimulationRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['created_by'] = Auth::user()?->name ?? 'Admin';

        $sim = RoyaltySimulation::create($validated);

        ActivityLog::record('Royalty', 'Create', "Membuat simulasi royalti baru: {$sim->simulation_number}");

        return redirect()->route('calculator.index', ['open_id' => $sim->id])
            ->with('toast', [
                'title'   => 'Simulasi Berhasil Disimpan',
                'message' => "Simulasi {$sim->simulation_number} berhasil disimpan ke riwayat.",
                'variant' => 'success',
            ]);
    }

    /**
     * Convert simulation to real Royalty record (Save as Royalty).
     */
    public function saveAsRoyalty(int $id): RedirectResponse
    {
        $sim = RoyaltySimulation::with(['composer', 'songAsset', 'contract'])->findOrFail($id);

        // Reuse existing Royalty model boot auto-number & auto-calc logic
        $royalty = Royalty::create([
            'composer_id'        => $sim->composer_id,
            'song_asset_id'      => $sim->song_asset_id,
            'contract_id'        => $sim->contract_id,
            'gross_amount'       => $sim->gross_amount,
            'platform'           => $sim->platform,
            'platform_fee'       => $sim->platform_fee_amount,
            'royalty_percentage' => $sim->royalty_percentage,
            'earned_date'        => $sim->simulation_date ?? now(),
            'status'             => 'Pending',
            'notes'              => "Dibuat otomatis dari Simulasi " . $sim->simulation_number . ($sim->notes ? " | " . $sim->notes : ""),
        ]);

        ActivityLog::record('Royalty', 'Create', "Konversi simulasi {$sim->simulation_number} menjadi royalti resmi {$royalty->royalty_number}");

        if (Auth::user()?->isAdmin()) {
            return redirect()->route('royalties.show', $royalty->id)
                ->with('toast', [
                    'title'   => 'Royalti Resmi Terbuat',
                    'message' => "Simulasi {$sim->simulation_number} telah dikonversi menjadi Royalti {$royalty->royalty_number}.",
                    'variant' => 'success',
                ]);
        }

        return redirect()->route('calculator.index')
            ->with('toast', [
                'title'   => 'Royalti Resmi Terbuat',
                'message' => "Simulasi {$sim->simulation_number} telah dikonversi menjadi Royalti {$royalty->royalty_number}.",
                'variant' => 'success',
            ]);
    }

    /**
     * Export simulation calculation as PDF.
     */
    public function exportPdf(int $id, Request $request): Response
    {
        $sim = RoyaltySimulation::with(['composer', 'songAsset', 'contract'])->findOrFail($id);

        $pdf = Pdf::loadView('calculator.pdf_simulation', compact('sim'))
            ->setPaper('a4', 'portrait');

        // Filename: Royalty-Simulation-August-2026.pdf
        $monthName = now()->format('F-Y');
        $filename  = 'Royalty-Simulation-' . $monthName . '.pdf';
        $output    = $pdf->output();

        $dispositionType = ($request->input('download') === '1') ? 'attachment' : 'inline';

        ActivityLog::record('Royalty', 'Export PDF', "Export PDF Simulasi Royalti: {$sim->simulation_number}");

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
     * Delete simulation from history.
     */
    public function destroy(int $id): RedirectResponse
    {
        $sim = RoyaltySimulation::findOrFail($id);
        $num = $sim->simulation_number;
        $sim->delete();

        ActivityLog::record('Royalty', 'Delete', "Menghapus simulasi royalti: {$num}");

        return redirect()->route('calculator.index')
            ->with('toast', [
                'title'   => 'Berhasil',
                'message' => "Simulasi {$num} berhasil dihapus dari riwayat.",
                'variant' => 'warning',
            ]);
    }
}
