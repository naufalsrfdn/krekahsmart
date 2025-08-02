<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserKeluargaController;
use App\Http\Controllers\UserWargaController;
use App\Http\Controllers\AdminKelompokController;
use App\Http\Controllers\AdminKeluargaController;
use App\Http\Controllers\AdminWargaController;
use App\Http\Controllers\AdminExportController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Halaman Selamat Datang
Route::get('/', function () {
    return view('welcome');
})->name('welcome');


// Rute Autentikasi Breeze (Login, Register, Logout, Password Reset, etc.)
require __DIR__.'/auth.php';

Route::get('/admin/warga/search-keluarga', [AdminWargaController::class, 'searchKeluarga'])
    ->name('admin.warga.search_keluarga');
// ======================================
// Rute Setelah Autentikasi (Dashboard & Profile)
// ======================================
Route::middleware(['auth'])->group(function () {
    // Rute Dashboard Umum (akan diarahkan ulang berdasarkan peran)
    Route::get('/dashboard', [DashboardController::class, 'index'])
         ->name('dashboard');

    // Rute Profil (bisa diakses admin dan user)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


    // ======================================
    // Rute Khusus Admin
    // ======================================
    Route::middleware(['can:isAdmin'])->group(function () {
        Route::get('/admin/dashboard', [DashboardController::class, 'adminDashboard'])
             ->name('admin.dashboard');

        // --- Manajemen Keluarga Admin ---
        Route::resource('admin/keluarga', AdminKeluargaController::class)->names('admin.keluarga');
        Route::get('admin/keluarga/search-user', [AdminKeluargaController::class, 'searchUser'])
             ->name('admin.keluarga.search_user');

        // --- Manajemen Warga Admin ---
        Route::resource('admin/warga', AdminWargaController::class)->names('admin.warga');
        Route::get('admin/warga/search-keluarga', [AdminWargaController::class, 'searchKeluarga'])
             ->name('admin.warga.search_keluarga');

        // --- Manajemen Kelompok Admin ---
        Route::resource('admin/kelompok', AdminKelompokController::class)->names('admin.kelompok');
        Route::post('admin/kelompok/{kelompok}/anggota', [AdminKelompokController::class, 'addMember'])
             ->name('admin.kelompok.add_member');
        Route::delete('admin/kelompok/{kelompok}/anggota/{warga}', [AdminKelompokController::class, 'removeMember'])
              ->name('admin.kelompok.remove_member');
        Route::put('admin/kelompok/{kelompok}/anggota/{warga}', [AdminKelompokController::class, 'updateMember'])
              ->name('admin.kelompok.update_member');
        Route::get('admin/kelompok/{kelompok}/search-warga', [AdminKelompokController::class, 'searchWarga'])
              ->name('admin.kelompok.search_warga');

        // --- Rute Ekspor Data (Admin Only) ---
        Route::prefix('admin/export')->name('admin.export.')->group(function () {
            Route::get('/', [AdminExportController::class, 'index'])->name('index');
            Route::get('/keluarga', [AdminExportController::class, 'exportKeluarga'])->name('keluarga');
            Route::get('/warga', [AdminExportController::class, 'exportWarga'])->name('warga');
            Route::get('/warga-per-rt', [AdminExportController::class, 'exportWargaPerRt'])->name('warga_per_rt');
            Route::get('/kelompok', [AdminExportController::class, 'exportKelompok'])->name('kelompok');
            Route::get('/kelompok-by-name', [AdminExportController::class, 'exportKelompokByName'])
               ->name('kelompok_by_name');
            Route::get('/keluarga-by-nokk', [AdminExportController::class, 'exportKeluargaByNoKK'])
               ->name('keluarga_by_nokk');
            // Endpoint AJAX pencarian keluarga untuk form export
            Route::get('/search-keluarga', [AdminExportController::class, 'searchKeluargaForExport'])
               ->name('search_keluarga_for_export');
        });

    });


    // ======================================
    // Rute Khusus User Biasa
    // ======================================
    Route::middleware(['can:isUser'])->group(function () {
        Route::get('/user/dashboard', [DashboardController::class, 'userDashboard'])
             ->name('user.dashboard');

        // Manajemen Keluarga User
        // Rute ini didefinisikan satu per satu karena tidak mengikuti pola resource standar
        Route::get('/user/keluarga/create', [UserKeluargaController::class, 'create'])->name('user.keluarga.create');
        Route::post('/user/keluarga', [UserKeluargaController::class, 'store'])->name('user.keluarga.store');
        Route::get('/user/keluarga', [UserKeluargaController::class, 'show'])->name('user.keluarga.show');
        Route::get('/user/keluarga/edit', [UserKeluargaController::class, 'edit'])->name('user.keluarga.edit');
        Route::put('/user/keluarga', [UserKeluargaController::class, 'update'])->name('user.keluarga.update');
        Route::delete('/user/keluarga', [UserKeluargaController::class, 'destroy'])->name('user.keluarga.destroy');


        // Manajemen Warga User
        // Menggunakan resource, kecuali 'index' (list warga ada di detail keluarga)
        Route::resource('user/warga', UserWargaController::class)->except(['index'])->names('user.warga');
    });
});