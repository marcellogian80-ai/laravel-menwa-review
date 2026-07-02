<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\PengumumanController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\AbsensiController;
use App\Http\Middleware\AdminMiddleware;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/anggota/export', [AnggotaController::class, 'export'])->name('anggota.export');
    Route::delete('/profile/foto', [ProfileController::class, 'destroyFoto'])->name('profile.foto.destroy');
});

require __DIR__.'/auth.php';

// ROUTE ADMIN (langsung panggil class middleware)
Route::middleware(['auth', AdminMiddleware::class])->group(function () {
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');
    
    Route::get('/pengumuman/export', [PengumumanController::class, 'export'])->name('pengumuman.export');
     Route::get('/jadwal/export', [JadwalController::class, 'export'])->name('jadwal.export');
    Route::resource('/jadwal', JadwalController::class);
    Route::resource('/pengumuman', PengumumanController::class);
    Route::resource('/anggota', AnggotaController::class);
    
    Route::get('/absensi', [AbsensiController::class, 'index'])->name('absensi.index');
    Route::get('/absensi/{id}/edit', [AbsensiController::class, 'edit'])->name('absensi.edit');
    Route::put('/absensi/{id}', [AbsensiController::class, 'update'])->name('absensi.update');
    Route::delete('/absensi/{id}', [AbsensiController::class, 'destroy'])->name('absensi.destroy');
});

// ROUTE ANGGOTA BIASA
Route::middleware(['auth'])->group(function () {
    Route::get('/jadwal-anggota', [JadwalController::class, 'userIndex'])->name('jadwal.user');
    Route::get('/pengumuman-anggota', [PengumumanController::class, 'userIndex'])->name('pengumuman.user');
    Route::get('/absensi/create', [AbsensiController::class, 'create'])->name('absensi.create');
    Route::post('/absensi/store', [AbsensiController::class, 'store'])->name('absensi.store');
    Route::get('/riwayat-absensi', [AbsensiController::class, 'riwayat'])->name('absensi.riwayat');
});