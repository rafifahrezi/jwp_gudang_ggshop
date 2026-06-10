<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\MasterController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->prefix('dashboard')->group(function () {
    Route::get('/summary', [DashboardController::class, 'summary']);
    Route::get('/low-stocks', [DashboardController::class, 'lowStocks']);
    Route::get('/recent-transactions', [DashboardController::class, 'recentTransactions']);
    Route::get('/chart-data', [DashboardController::class, 'chartData']);
});
Route::middleware(['auth:sanctum'])->group(function () {
    Route::prefix('laporan')->group(function () {
        Route::get('/data', [App\Http\Controllers\LaporanController::class, 'getData'])
            ->name('laporan.get-data');
        Route::get('/stats', [App\Http\Controllers\LaporanController::class, 'getStats'])
            ->name('laporan.get-stats');
        Route::post('/export-pdf', [App\Http\Controllers\LaporanController::class, 'exportPDF'])
            ->name('laporan.export-pdf');
        Route::post('/export-excel', [App\Http\Controllers\LaporanController::class, 'exportExcel'])
            ->name('laporan.export-excel');

        Route::get('/categories', [LaporanController::class, 'categories']);

        Route::get('/data', [LaporanController::class, 'getData']);
    });
});

Route::controller(MasterController::class)->group(function () {
    // ========== PENGGUNA ROUTES ==========
    Route::prefix('users')->middleware(['auth:sanctum', 'role:owner'])->group(function () {
        Route::get('/', 'getUsers')->name('users.index');
        Route::post('/', 'storeUser')->name('users.store');
        Route::put('/{user}', 'updateUser')->name('users.update');
        Route::delete('/{user}', 'destroyUser')->name('users.destroy');
    });
    Route::prefix('barangs')->group(function () {
        Route::get('/', 'getBarangs');
        Route::post('/', 'storeBarang');
        Route::get('/barangs/next-code/{id}', 'getNextCode');
        Route::put('/{barang}', 'updateBarang');
        Route::delete('/{barang}', 'deleteBarang');
    });
    Route::prefix('categories')->group(function () {
        Route::get('/', 'getCategories');
        Route::post('/', 'storeCategory');
        Route::put('/{category}', 'updateCategory');
        Route::delete('/{category}', 'deleteCategory');
    });
});

Route::prefix('barang-masuk')->group(function () {
    Route::get('/', [App\Http\Controllers\MasukController::class, 'getData'])
        ->name('barang-masuk.get-data');
    Route::post('/', [App\Http\Controllers\MasukController::class, 'store'])
        ->name('barang-masuk.store');
});
Route::prefix('barang-keluar')->group(function () {
    Route::get('/', [App\Http\Controllers\KeluarController::class, 'getData'])
        ->name('barang-keluar.get-data');
    Route::post('/', [App\Http\Controllers\KeluarController::class, 'store'])
        ->name('barang-keluar.store');
});
