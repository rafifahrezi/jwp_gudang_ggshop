<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MasterController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');
});

Route::middleware(['auth:sanctum', config('jetstream.auth_session'), 'verified'])->group(function () {
    // ========== LAPORAN ROUTES ==========
    Route::prefix('laporan')->group(function () {
        Route::get('/', [App\Http\Controllers\LaporanController::class, 'index'])
            ->name('laporan.index');
    });
});

Route::middleware('auth')->group(function () {

    // Persediaan Barang Routes
    Route::get('/sedia', function () {
        return view('pages.sedia');
    })->name('pages.sedia');
    Route::prefix('persediaan-barang')->group(function () {
        Route::get('/', [App\Http\Controllers\MasterController::class, 'persediaan'])
            ->name('pages.persediaan');
    });

    Route::get('/laporan', function () {
        return view('pages.laporan');
    })->name('laporan');

    // Route::get('/barang-masuk', function () {
    //     return view('pages.masuk');
    // })->name('masuk');
    Route::prefix('barang-masuk')->group(function () {
        Route::get('/', [App\Http\Controllers\MasukController::class, 'index'])
            ->name('pages.masuk');
    });
    // Route::get('/barang-keluar', function () {
    //     return view('pages.keluar');
    // })->name('keluar');
    Route::prefix('barang-keluar')->group(function () {
        Route::get('/', [App\Http\Controllers\KeluarController::class, 'index'])
            ->name('pages.keluar');
    });

    // Route::get('/master-data', [MasterController::class, 'index'])
    //     ->name('master.index');

    // Master Data Routes
    Route::prefix('master')->name('master.')->group(function () {
        // View
        Route::get('/', [MasterController::class, 'index'])->name('index');

        // Kategori
        // Route::post('/kategori', [MasterController::class, 'storeCategory'])->name('kategori.store');
        // Route::put('/kategori/{category}', [MasterController::class, 'updateCategory'])->name('kategori.update');
        // Route::delete('/kategori/{category}', [MasterController::class, 'deleteCategory'])->name('kategori.delete');

        // Barang
        // Route::post('/barang', [MasterController::class, 'storeBarang'])->name('barang.store');
        // Route::put('/barang/{barang}', [MasterController::class, 'updateBarang'])->name('barang.update');
        // Route::delete('/barang/{barang}', [MasterController::class, 'deleteBarang'])->name('barang.delete');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
