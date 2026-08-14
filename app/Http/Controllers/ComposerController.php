<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreComposerRequest;
use App\Http\Requests\UpdateComposerRequest;
use App\Models\Composer;
use App\Models\ActivityLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ComposerController extends Controller
{
    /**
     * Display a paginated listing of composers with mini dashboard metrics, search, & filters.
     */
    public function index(Request $request): View
    {
        // 1. Calculate Mini Dashboard Section Stats
        $stats = [
            'total'          => Composer::count(),
            'active'         => Composer::active()->count(),
            'inactive'       => Composer::where('status', 'Inactive')->count(),
            'new_this_month' => Composer::whereYear('created_at', now()->year)
                                        ->whereMonth('created_at', now()->month)
                                        ->count(),
        ];

        // 2. Query Paginated Composers with Search & Filter Scopes
        $composers = Composer::search($request->input('search'))
            ->filter($request->only(['status', 'country']))
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        // 3. Distinct Countries for Filter Dropdown
        $countries = Composer::select('country')
            ->whereNotNull('country')
            ->distinct()
            ->pluck('country');

        return view('composers.index', compact('composers', 'stats', 'countries'));
    }

    /**
     * Show the form for creating a new composer.
     */
    public function create(): View
    {
        return view('composers.create');
    }

    /**
     * Store a newly created composer in storage.
     */
    public function store(StoreComposerRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('composers', 'public');
        }

        $composer = Composer::create($validated);
        ActivityLog::record('Composer', 'Create', "Menambahkan composer baru: {$composer->full_name}");

        return redirect()->route('composers.index')
            ->with('toast', [
                'title' => 'Berhasil',
                'message' => 'Composer created successfully.',
                'variant' => 'success'
            ]);
    }

    /**
     * Display the specified composer profile details.
     */
    public function show(Composer $composer): View
    {
        $composer->load(['songAssets', 'contracts', 'invoices', 'royalties']);
        return view('composers.show', compact('composer'));
    }

    /**
     * Show the form for editing the specified composer.
     */
    public function edit(Composer $composer): View
    {
        return view('composers.edit', compact('composer'));
    }

    /**
     * Update the specified composer in storage.
     */
    public function update(UpdateComposerRequest $request, Composer $composer): RedirectResponse
    {
        $validated = $request->validated();

        if ($request->hasFile('photo')) {
            // Delete old photo if exists
            if ($composer->photo && Storage::disk('public')->exists($composer->photo)) {
                Storage::disk('public')->delete($composer->photo);
            }
            $validated['photo'] = $request->file('photo')->store('composers', 'public');
        }

        $composer->update($validated);
        ActivityLog::record('Composer', 'Update', "Memperbarui data composer: {$composer->full_name}");

        return redirect()->route('composers.index')
            ->with('toast', [
                'title' => 'Berhasil',
                'message' => 'Composer updated successfully.',
                'variant' => 'success'
            ]);
    }

    /**
     * Soft delete the specified composer from storage.
     */
    public function destroy(Composer $composer): RedirectResponse
    {
        $name = $composer->full_name;
        $composer->delete();
        ActivityLog::record('Composer', 'Delete', "Menghapus (soft delete) composer: {$name}");

        return redirect()->route('composers.index')
            ->with('toast', [
                'title' => 'Berhasil',
                'message' => 'Composer deleted successfully.',
                'variant' => 'warning'
            ]);
    }

    /**
     * Display a listing of soft-deleted composers (Trash).
     */
    public function trash(): View
    {
        $trashedComposers = Composer::onlyTrashed()
            ->orderBy('deleted_at', 'desc')
            ->paginate(10);

        return view('composers.trash', compact('trashedComposers'));
    }

    /**
     * Restore the soft-deleted composer.
     */
    public function restore(int $id): RedirectResponse
    {
        $composer = Composer::onlyTrashed()->findOrFail($id);
        $composer->restore();
        ActivityLog::record('Composer', 'Restore', "Memulihkan composer: {$composer->full_name}");

        return redirect()->route('composers.trash')
            ->with('toast', [
                'title' => 'Berhasil',
                'message' => 'Composer restored successfully.',
                'variant' => 'success'
            ]);
    }
}
