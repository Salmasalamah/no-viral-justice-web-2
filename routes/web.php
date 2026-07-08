<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LaporanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () { return view('welcome'); });

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [LaporanController::class, 'index'])->name('dashboard');
    Route::post('/laporan', [LaporanController::class, 'store'])->name('laporan.store');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Akses Admin (Sudah dibypass, tinggal login pasti bisa akses)
Route::middleware(['auth'])->group(function () {
    Route::get('/admin-panel', [LaporanController::class, 'adminIndex'])->name('admin.index');
    Route::patch('/laporan/{id}/update', [LaporanController::class, 'updateStatus'])->name('laporan.updateStatus');
});

require __DIR__.'/auth.php';