<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\PesanController;

/*
|--------------------------------------------------------------------------
| Public Pages
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tentang', [PageController::class, 'tentang'])->name('tentang');

// Kontak (frontend)
Route::get('/kontak', [KontakController::class, 'index'])->name('kontak');
Route::post('/kontak/kirim', [PesanController::class, 'store'])->name('pesan.store');

// Galeri & Berita (frontend)
Route::get('/galeri', [GaleriController::class, 'indexFrontend'])->name('galeri.index');
Route::get('/berita', [BeritaController::class, 'indexFrontend'])->name('berita.index');
Route::get('/berita/{id}', [BeritaController::class, 'detail'])->name('berita.show');

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| User Dashboard (non-admin)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->get('/dashboard', [PageController::class, 'dashboard'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| Admin Area
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/', [AdminDashboardController::class, 'redirectToDashboard']);
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

    /*
    |--------------------------------------------------------------------------
    | Berita
    |--------------------------------------------------------------------------
    */
    Route::resource('berita', BeritaController::class)
        ->except(['show'])
        ->names('admin.berita')
        ->parameters(['berita' => 'id']);

    // Sampah Berita
    Route::get('berita-sampah', [BeritaController::class, 'trash'])->name('admin.berita.trash');
    Route::post('berita/{id}/restore', [BeritaController::class, 'restore'])->name('admin.berita.restore');
    Route::delete('berita/{id}/force-delete', [BeritaController::class, 'forceDelete'])->name('admin.berita.forceDelete');
    Route::post('berita/restore-all', [BeritaController::class, 'restoreAll'])->name('admin.berita.restoreAll');
    // Ubah DELETE menjadi POST supaya tombol "Hapus Semua" tidak 404
    Route::post('berita/force-delete-all', [BeritaController::class, 'forceDeleteAll'])->name('admin.berita.forceDeleteAll');

    /*
    |--------------------------------------------------------------------------
    | Galeri
    |--------------------------------------------------------------------------
    */
    Route::resource('galeri', GaleriController::class)
        ->except(['show'])
        ->names('admin.galeri')
        ->parameters(['galeri' => 'id']);

    // Sampah Galeri
    Route::get('galeri-sampah', [GaleriController::class, 'trash'])->name('admin.galeri.trash');
    Route::post('galeri/{id}/restore', [GaleriController::class, 'restore'])->name('admin.galeri.restore');
    Route::delete('galeri/{id}/force-delete', [GaleriController::class, 'forceDelete'])->name('admin.galeri.forceDelete');
    Route::post('galeri/restore-all', [GaleriController::class, 'restoreAll'])->name('admin.galeri.restoreAll');
    // Ubah DELETE menjadi POST
    Route::post('galeri/force-delete-all', [GaleriController::class, 'forceDeleteAll'])->name('admin.galeri.forceDeleteAll');

    /*
    |--------------------------------------------------------------------------
    | Kontak (Admin)
    |--------------------------------------------------------------------------
    */
    Route::get('/kontak', [KontakController::class, 'adminIndex'])->name('admin.kontak.index');
    Route::post('/kontak/update', [KontakController::class, 'update'])->name('admin.kontak.update');

    /*
    |--------------------------------------------------------------------------
    | Pesan Masuk
    |--------------------------------------------------------------------------
    */
    Route::get('pesan', [PesanController::class, 'index'])->name('admin.pesan.index');
    Route::get('pesan/{id}', [PesanController::class, 'show'])->name('admin.pesan.show');
    Route::delete('pesan/{id}', [PesanController::class, 'destroy'])->name('admin.pesan.destroy');

    // Sampah Pesan
    Route::get('pesan-sampah', [PesanController::class, 'trash'])->name('admin.pesan.trash');
    Route::post('pesan/{id}/restore', [PesanController::class, 'restore'])->name('admin.pesan.restore');
    Route::delete('pesan/{id}/force-delete', [PesanController::class, 'forceDelete'])->name('admin.pesan.forceDelete');
    Route::post('pesan/restore-all', [PesanController::class, 'restoreAll'])->name('admin.pesan.restoreAll');
    // Ubah DELETE menjadi POST
    Route::post('pesan/force-delete-all', [PesanController::class, 'forceDeleteAll'])->name('admin.pesan.forceDeleteAll');
});

require __DIR__ . '/auth.php';
