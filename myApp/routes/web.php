<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DokterController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\UserManagementController;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman Publik
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    if (auth()->check()) {
        return match (auth()->user()->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'dokter' => redirect()->route('dokter.dashboard'),
            'pasien' => redirect()->route('pasien.dashboard'),
            default => redirect()->route('login'),
        };
    }

    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


/*
|--------------------------------------------------------------------------
| Dashboard Pasien
|--------------------------------------------------------------------------
*/


Route::middleware([
    'auth',
    RoleMiddleware::class . ':pasien',
])
    ->prefix('pasien')
    ->name('pasien.')
    ->group(function () {
        Route::get('/dashboard', [PasienController::class, 'dashboard'])
            ->name('dashboard');

        Route::get('/pendaftaran', [PasienController::class, 'createKunjungan'])
            ->name('pendaftaran');

        Route::post('/pendaftaran', [PasienController::class, 'storeKunjungan'])
            ->name('pendaftaran.store');

        Route::get('/antrean', [PasienController::class, 'antrean'])
            ->name('antrean');

        Route::get('/riwayat', [PasienController::class, 'riwayat'])
            ->name('riwayat');

        Route::get('/status-antrean', [PasienController::class, 'statusAntrean'])
            ->name('status-antrean');
    });

/*
|--------------------------------------------------------------------------
| Dashboard Dokter
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    RoleMiddleware::class . ':dokter',
])->prefix('dokter')->name('dokter.')->group(function () {

    // Dashboard dokter
    Route::get('/dashboard', [
        DokterController::class,
        'dashboard'
    ])->name('dashboard');

    // Melihat daftar pasien
    Route::get('/pasien', [
        DokterController::class,
        'pasien'
    ])->name('pasien');

    // Menyimpan pasien baru
    Route::post('/pasien', [
        DokterController::class,
        'simpanPasien'
    ])->name('pasien.simpan');

    // Memperbarui data pasien
    Route::put('/pasien/{id}', [
        DokterController::class,
        'updatePasien'
    ])->name('pasien.update');

    // Menghapus data pasien
    Route::delete('/pasien/{id}', [
        DokterController::class,
        'hapusPasien'
    ])->name('pasien.hapus');

    // Detail pasien
    Route::get('/pasien/{id}', [
        DokterController::class,
        'detailPasien'
    ])->name('pasien.detail');

    // Menu melakukan pemeriksaan
    Route::get('/pemeriksaan', [
        DokterController::class,
        'pemeriksaan'
    ])->name('pemeriksaan');

    Route::post('/pemeriksaan-tambah', [
        DokterController::class,
        'tambahPemeriksaanDiagnosis'
    ])->name('pemeriksaan.tambah');

    Route::post('/antrean/{kunjunganId}/panggil', [
        DokterController::class,
        'panggilAntrean'
    ])->name('antrean.panggil');

    Route::post('/pemeriksaan/{kunjunganId}', [
        DokterController::class,
        'simpanPemeriksaan'
    ])->name('pemeriksaan.simpan');

// Menu catat diagnosis
Route::get('/diagnosis', [
    DokterController::class,
    'diagnosis'
])->name('diagnosis');

Route::post('/diagnosis-tambah', [
    DokterController::class,
    'tambahDiagnosisPasien'
])->name('diagnosis.tambah');

Route::post('/diagnosis/{kunjunganId}', [
    DokterController::class,
    'simpanDiagnosis'
])->name('diagnosis.simpan');

// Menu riwayat pasien
Route::get('/riwayat', [
    DokterController::class,
    'riwayat'
])->name('riwayat');

Route::get('/riwayat/cetak', [
    DokterController::class,
    'cetakRiwayat'
])->name('riwayat.cetak');



});

/*
|--------------------------------------------------------------------------
| Dashboard Admin
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    RoleMiddleware::class . ':admin',
])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [AdminController::class, 'dashboard'])
            ->name('dashboard');

        Route::resource('/users', UserManagementController::class)
            ->except(['show']);

        Route::get('/pasien', [AdminController::class, 'pasien'])
            ->name('pasien.index');
        Route::put('/pasien/{pasien}', [AdminController::class, 'updatePasien'])
            ->name('pasien.update');
        Route::delete('/pasien/{pasien}', [AdminController::class, 'destroyPasien'])
            ->name('pasien.destroy');

        Route::get('/dokter', [AdminController::class, 'dokter'])
            ->name('dokter.index');
        Route::put('/dokter/{dokter}', [AdminController::class, 'updateDokter'])
            ->name('dokter.update');

        Route::get('/poli', [AdminController::class, 'poli'])
            ->name('poli.index');
        Route::post('/poli', [AdminController::class, 'storePoli'])
            ->name('poli.store');
        Route::put('/poli/{poli}', [AdminController::class, 'updatePoli'])
            ->name('poli.update');
        Route::delete('/poli/{poli}', [AdminController::class, 'destroyPoli'])
            ->name('poli.destroy');

        Route::get('/kunjungan', [AdminController::class, 'kunjungan'])
            ->name('kunjungan.index');
        Route::patch('/kunjungan/{kunjungan}/status', [AdminController::class, 'updateKunjunganStatus'])
            ->name('kunjungan.status');

        Route::get('/antrean', [AdminController::class, 'antrean'])
            ->name('antrean.index');
        Route::patch('/antrean/{antrean}/status', [AdminController::class, 'updateAntreanStatus'])
            ->name('antrean.status');

        Route::get('/laporan', [AdminController::class, 'laporan'])
            ->name('laporan.index');
        Route::get('/laporan/cetak', [AdminController::class, 'cetakLaporan'])
            ->name('laporan.cetak');
    });
