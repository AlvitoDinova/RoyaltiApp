<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ComposerController;
use App\Http\Controllers\SongAssetController;

/*
|--------------------------------------------------------------------------
| Web Routes - Royalti App (Sprint 3 Asset Lagu Module)
|--------------------------------------------------------------------------
*/

// Dashboard Route
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/dashboard', [DashboardController::class, 'index']);

// Sprint 2: Composer Management Module Routes
Route::get('/composers/trash', [ComposerController::class, 'trash'])->name('composers.trash');
Route::post('/composers/{id}/restore', [ComposerController::class, 'restore'])->name('composers.restore');
Route::resource('composers', ComposerController::class);

// Sprint 3: Asset Lagu Management Module Routes
Route::get('/assets/trash',           [SongAssetController::class, 'trash'])->name('assets.trash');
Route::post('/assets/{id}/restore',   [SongAssetController::class, 'restore'])->name('assets.restore');
Route::delete('/assets/{id}/force',   [SongAssetController::class, 'forceDelete'])->name('assets.force-delete');
Route::resource('assets', SongAssetController::class);

Route::get('/contracts', function () {
    return view('placeholder', [
        'title'  => 'Kontrak',
        'icon'   => 'bi-file-earmark-text',
        'sprint' => 'Sprint 4 (Contract Module)',
    ]);
})->name('contracts.index');

Route::get('/invoices', function () {
    return view('placeholder', [
        'title'  => 'Invoice',
        'icon'   => 'bi-receipt',
        'sprint' => 'Sprint 5 (Invoice Module)',
    ]);
})->name('invoices.index');

Route::get('/royalties', function () {
    return view('placeholder', [
        'title'  => 'Royalti',
        'icon'   => 'bi-cash-stack',
        'sprint' => 'Sprint 6 (Royalty Module)',
    ]);
})->name('royalties.index');

Route::get('/calculator', function () {
    return view('placeholder', [
        'title'  => 'Royalty Calculator',
        'icon'   => 'bi-calculator',
        'sprint' => 'Sprint 8 (Royalty Calculator)',
    ]);
})->name('calculator.index');

Route::get('/reports', function () {
    return view('placeholder', [
        'title'  => 'Laporan',
        'icon'   => 'bi-file-earmark-bar-graph',
        'sprint' => 'Sprint 8 (Reporting System)',
    ]);
})->name('reports.index');
