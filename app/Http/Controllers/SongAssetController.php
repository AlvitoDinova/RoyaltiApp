<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSongAssetRequest;
use App\Http\Requests\UpdateSongAssetRequest;
use App\Models\Composer;
use App\Models\SongAsset;
use App\Models\ActivityLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SongAssetController extends Controller
{
    /**
     * Display a paginated listing of song assets with mini dashboard metrics, search & filters.
     */
    public function index(Request $request): View
    {
        // 1. Mini Dashboard Stats
        $stats = [
            'total'         => SongAsset::count(),
            'active'        => SongAsset::active()->count(),
            'inactive'      => SongAsset::where('status', 'Inactive')->count(),
            'genre_count'   => SongAsset::distinct('genre')->count('genre'),
        ];

        // 2. Paginated listing with search, filter, sort
        $assets = SongAsset::with('composer')
            ->search($request->input('search'))
            ->filter($request->only(['composer_id', 'genre', 'status']))
            ->sorted($request->input('sort_by'), $request->input('sort_dir'))
            ->paginate(10)
            ->withQueryString();

        // 3. Composers for filter dropdown (only active)
        $composers = Composer::active()->orderBy('full_name')->get();

        // 4. Genre options from model constant
        $genres = SongAsset::genreOptions();

        return view('assets.index', compact('assets', 'stats', 'composers', 'genres'));
    }

    /**
     * Show the form for creating a new song asset.
     */
    public function create(): View
    {
        $composers = Composer::active()->orderBy('full_name')->get();
        $genres    = SongAsset::genreOptions();

        return view('assets.create', compact('composers', 'genres'));
    }

    /**
     * Store a newly created song asset in storage.
     */
    public function store(StoreSongAssetRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['created_by'] = 'Admin';
        $validated['updated_by'] = 'Admin';

        $asset = SongAsset::create($validated);
        ActivityLog::record('Asset', 'Create', "Menambahkan asset lagu baru: {$asset->title} ({$asset->asset_code})");

        return redirect()->route('assets.index')
            ->with('toast', [
                'title'   => 'Berhasil',
                'message' => 'Asset lagu berhasil ditambahkan ke katalog.',
                'variant' => 'success',
            ]);
    }

    /**
     * Display the specified song asset detail.
     */
    public function show(SongAsset $asset): View
    {
        $asset->load('composer', 'royalties');
        return view('assets.show', compact('asset'));
    }

    /**
     * Show the form for editing the specified song asset.
     */
    public function edit(SongAsset $asset): View
    {
        $composers = Composer::active()->orderBy('full_name')->get();
        $genres    = SongAsset::genreOptions();

        return view('assets.edit', compact('asset', 'composers', 'genres'));
    }

    /**
     * Update the specified song asset in storage.
     */
    public function update(UpdateSongAssetRequest $request, SongAsset $asset): RedirectResponse
    {
        $validated = $request->validated();
        $validated['updated_by'] = 'Admin';

        $asset->update($validated);
        ActivityLog::record('Asset', 'Update', "Memperbarui data asset lagu: {$asset->title}");

        return redirect()->route('assets.index')
            ->with('toast', [
                'title'   => 'Berhasil',
                'message' => 'Data asset lagu berhasil diperbarui.',
                'variant' => 'success',
            ]);
    }

    /**
     * Soft delete the specified song asset.
     */
    public function destroy(SongAsset $asset): RedirectResponse
    {
        $title = $asset->title;
        $asset->delete();
        ActivityLog::record('Asset', 'Delete', "Menghapus (soft delete) asset lagu: {$title}");

        return redirect()->route('assets.index')
            ->with('toast', [
                'title'   => 'Berhasil',
                'message' => 'Asset lagu berhasil dipindahkan ke tempat sampah.',
                'variant' => 'warning',
            ]);
    }

    /**
     * Display a listing of soft-deleted song assets (Trash).
     */
    public function trash(): View
    {
        $trashedAssets = SongAsset::onlyTrashed()
            ->with('composer')
            ->orderBy('deleted_at', 'desc')
            ->paginate(10);

        return view('assets.trash', compact('trashedAssets'));
    }

    /**
     * Restore a soft-deleted song asset.
     */
    public function restore(int $id): RedirectResponse
    {
        $asset = SongAsset::onlyTrashed()->findOrFail($id);
        $asset->restore();
        ActivityLog::record('Asset', 'Restore', "Memulihkan asset lagu: {$asset->title}");

        return redirect()->route('assets.trash')
            ->with('toast', [
                'title'   => 'Berhasil',
                'message' => 'Asset lagu berhasil dipulihkan.',
                'variant' => 'success',
            ]);
    }

    /**
     * Permanently delete a soft-deleted song asset.
     */
    public function forceDelete(int $id): RedirectResponse
    {
        $asset = SongAsset::onlyTrashed()->findOrFail($id);
        $title = $asset->title;
        $asset->forceDelete();
        ActivityLog::record('Asset', 'Delete', "Menghapus permanen asset lagu: {$title}");

        return redirect()->route('assets.trash')
            ->with('toast', [
                'title'   => 'Berhasil',
                'message' => 'Asset lagu berhasil dihapus permanen.',
                'variant' => 'danger',
            ]);
    }
}
