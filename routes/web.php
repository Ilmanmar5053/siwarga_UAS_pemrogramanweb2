<?php

use App\Http\Controllers\AnggotaKeluargaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WargaController;
use App\Http\Middleware\EnsureUserIsAdmin;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/anggota-keluarga/export-pdf', [AnggotaKeluargaController::class, 'exportPdf'])
        ->name('anggota-keluarga.export-pdf');
    Route::resource('anggota-keluarga', AnggotaKeluargaController::class)
        ->parameters(['anggota-keluarga' => 'anggotaKeluarga'])
        ->except(['show']);

    Route::get('/pengaduan/export-pdf', [PengaduanController::class, 'exportPdf'])
        ->name('pengaduan.export-pdf');
    Route::resource('pengaduan', PengaduanController::class);

    Route::middleware(EnsureUserIsAdmin::class)->group(function () {
        Route::patch('/pengaduan/{pengaduan}/status', [PengaduanController::class, 'updateStatus'])
            ->name('pengaduan.update-status');
        Route::get('/warga/export-pdf', [WargaController::class, 'exportPdf'])->name('warga.export-pdf');
        Route::get('/warga', [WargaController::class, 'index'])->name('warga.index');
        Route::get('/warga/create', [WargaController::class, 'create'])->name('warga.create');
        Route::post('/warga', [WargaController::class, 'store'])->name('warga.store');
        Route::get('/warga/{user}', [WargaController::class, 'show'])->name('warga.show');
        Route::get('/warga/{user}/edit', [WargaController::class, 'edit'])->name('warga.edit');
        Route::put('/warga/{user}', [WargaController::class, 'update'])->name('warga.update');
        Route::delete('/warga/{user}', [WargaController::class, 'destroy'])->name('warga.destroy');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
