<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ComposerController;
use App\Http\Controllers\SongAssetController;
use App\Http\Controllers\ContractController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\RoyaltyController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\RoyaltyCalculatorController;
use App\Http\Controllers\ReportController;

/*
|--------------------------------------------------------------------------
| Web Routes - Royalti App
|--------------------------------------------------------------------------
*/

// ── Public Authentication Routes ──
Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// ── Protected Application Routes (Requires Authentication) ──
Route::middleware(['auth'])->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Royalty Calculator Module Routes (Accessible to User & Admin)
    Route::get('/calculator',                                  [RoyaltyCalculatorController::class, 'index'])->name('calculator.index');
    Route::post('/calculator',                                 [RoyaltyCalculatorController::class, 'store'])->name('calculator.store');
    Route::post('/calculator/{id}/save-as-royalty',            [RoyaltyCalculatorController::class, 'saveAsRoyalty'])->name('calculator.save-as-royalty');
    Route::get('/calculator/{id}/export-pdf',                  [RoyaltyCalculatorController::class, 'exportPdf'])->name('calculator.export-pdf');
    Route::delete('/calculator/{id}',                          [RoyaltyCalculatorController::class, 'destroy'])->name('calculator.destroy');

    // Executive Reporting Center Routes (Accessible to User & Admin)
    Route::get('/reports',            [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export-pdf', [ReportController::class, 'exportPdf'])->name('reports.export-pdf');

    // ── Admin-Only Application Routes (Protected by EnsureAdmin Middleware) ──
    Route::middleware(['admin'])->group(function () {

        // Dashboard Routes
        Route::get('/',          [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard', [DashboardController::class, 'index']);

        // Composer Management Module Routes
        Route::get('/composers/trash',         [ComposerController::class, 'trash'])->name('composers.trash');
        Route::post('/composers/{id}/restore', [ComposerController::class, 'restore'])->name('composers.restore');
        Route::resource('composers', ComposerController::class);

        // Song Asset Management Module Routes
        Route::get('/assets/trash',           [SongAssetController::class, 'trash'])->name('assets.trash');
        Route::post('/assets/{id}/restore',   [SongAssetController::class, 'restore'])->name('assets.restore');
        Route::delete('/assets/{id}/force',   [SongAssetController::class, 'forceDelete'])->name('assets.force-delete');
        Route::resource('assets', SongAssetController::class);

        // Contract Management Module Routes
        Route::get('/contracts/trash',                             [ContractController::class, 'trash'])->name('contracts.trash');
        Route::post('/contracts/{id}/restore',                     [ContractController::class, 'restore'])->name('contracts.restore');
        Route::delete('/contracts/{id}/force',                     [ContractController::class, 'forceDelete'])->name('contracts.force-delete');
        Route::get('/contracts/assets-by-composer/{composerId}',   [ContractController::class, 'getAssetsByComposer'])->name('contracts.assets-by-composer');
        Route::get('/contracts/export-pdf',                       [ContractController::class, 'exportPdf'])->name('contracts.export-pdf');
        Route::get('/contracts/{id}/pdf',                          [ContractController::class, 'downloadSinglePdf'])->name('contracts.single-pdf');
        Route::resource('contracts', ContractController::class);

        // Invoice Management Module Routes
        Route::get('/invoices/trash',                              [InvoiceController::class, 'trash'])->name('invoices.trash');
        Route::post('/invoices/{id}/restore',                      [InvoiceController::class, 'restore'])->name('invoices.restore');
        Route::delete('/invoices/{id}/force',                      [InvoiceController::class, 'forceDelete'])->name('invoices.force-delete');
        Route::get('/invoices/contracts-by-composer/{composerId}', [InvoiceController::class, 'getContractsByComposer'])->name('invoices.contracts-by-composer');
        Route::get('/invoices/export-pdf',                         [InvoiceController::class, 'exportPdf'])->name('invoices.export-pdf');
        Route::get('/invoices/{id}/pdf',                           [InvoiceController::class, 'downloadSinglePdf'])->name('invoices.single-pdf');
        Route::resource('invoices', InvoiceController::class);

        // Royalty Management Module Routes
        Route::get('/royalties/trash',                                [RoyaltyController::class, 'trash'])->name('royalties.trash');
        Route::post('/royalties/{id}/restore',                        [RoyaltyController::class, 'restore'])->name('royalties.restore');
        Route::delete('/royalties/{id}/force',                        [RoyaltyController::class, 'forceDelete'])->name('royalties.force-delete');
        Route::get('/royalties/assets-by-composer/{composerId}',      [RoyaltyController::class, 'getAssetsByComposer'])->name('royalties.assets-by-composer');
        Route::get('/royalties/contracts-by-composer/{composerId}',   [RoyaltyController::class, 'getContractsByComposer'])->name('royalties.contracts-by-composer');
        Route::get('/royalties/invoices-by-composer/{composerId}',    [RoyaltyController::class, 'getInvoicesByComposer'])->name('royalties.invoices-by-composer');
        Route::get('/royalties/export-pdf',                           [RoyaltyController::class, 'exportPdf'])->name('royalties.export-pdf');
        Route::get('/royalties/{id}/pdf',                             [RoyaltyController::class, 'downloadSinglePdf'])->name('royalties.single-pdf');
        Route::resource('royalties', RoyaltyController::class);

        // System Monitoring & Activity Log Routes
        Route::resource('activity-logs', ActivityLogController::class)->only(['index', 'show']);
        Route::post('/notifications/mark-read', function () {
            session(['notifications_read' => true]);
            return response()->json(['success' => true]);
        })->name('notifications.mark-read');

        // User Management Routes
        Route::resource('users', UserController::class);

    });

});
