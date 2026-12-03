<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CmsGaleriController;
use App\Http\Controllers\Admin\CmsJadwalController;
use App\Http\Controllers\Admin\CmsLandingController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DomisiliLuarKotaController;
use App\Http\Controllers\Admin\KartuKeluargaController;
use App\Http\Controllers\Admin\KasController;
use App\Http\Controllers\Admin\ProgramKerjaController;
use App\Http\Controllers\Admin\UmatController;
use App\Http\Controllers\Admin\UmatMeninggalController;
use App\Http\Controllers\Admin\UmatPindahAgamaController;
use App\Http\Controllers\Admin\UmatPindahController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('landing.index');
Route::get('/media/galeri/{id}', [MediaController::class, 'gallery'])->whereNumber('id')->name('media.galeri');
Route::get('/media/setting/{key}', [MediaController::class, 'setting'])->name('media.setting');

// Admin Auth
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

// Protected Admin Panel
Route::middleware(['auth', 'perm'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Program Kerja (Akses seluruh role pengurus aktif)
    Route::get('/program-kerja', [ProgramKerjaController::class, 'index'])->name('program-kerja.index');
    Route::post('/program-kerja', [ProgramKerjaController::class, 'store'])->name('program-kerja.store');
    Route::put('/program-kerja/{programKerja}', [ProgramKerjaController::class, 'update'])->name('program-kerja.update');
    Route::delete('/program-kerja/{programKerja}', [ProgramKerjaController::class, 'destroy'])->name('program-kerja.destroy');
    Route::get('/reports/program-kerja/pdf', [ReportController::class, 'programKerjaPdf'])->name('reports.program-kerja.pdf');
    Route::get('/reports/program-kerja/excel', [ReportController::class, 'programKerjaExcel'])->name('reports.program-kerja.excel');

    // Data Umat & Mutasi
    Route::middleware('perm:umat')->group(function (): void {
        Route::get('/kartu-keluarga', [KartuKeluargaController::class, 'index'])->name('kartu-keluarga.index');
        Route::post('/kartu-keluarga', [KartuKeluargaController::class, 'store'])->name('kartu-keluarga.store');
        Route::get('/kartu-keluarga/{kartuKeluarga}', [KartuKeluargaController::class, 'show'])->name('kartu-keluarga.show');
        Route::put('/kartu-keluarga/{kartuKeluarga}', [KartuKeluargaController::class, 'update'])->name('kartu-keluarga.update');
        Route::delete('/kartu-keluarga/{kartuKeluarga}', [KartuKeluargaController::class, 'destroy'])->name('kartu-keluarga.destroy');

        Route::get('/umat', [UmatController::class, 'index'])->name('umat.index');
        Route::post('/umat', [UmatController::class, 'store'])->name('umat.store');
        Route::put('/umat/{umat}', [UmatController::class, 'update'])->name('umat.update');
        Route::delete('/umat/{umat}', [UmatController::class, 'destroy'])->name('umat.destroy');

        Route::get('/domisili-luar-kota', [DomisiliLuarKotaController::class, 'index'])->name('domisili-luar-kota.index');
        Route::post('/domisili-luar-kota', [DomisiliLuarKotaController::class, 'store'])->name('domisili-luar-kota.store');
        Route::put('/domisili-luar-kota/{umat}', [DomisiliLuarKotaController::class, 'update'])->name('domisili-luar-kota.update');
        Route::post('/domisili-luar-kota/{umat}/kembali', [DomisiliLuarKotaController::class, 'markReturned'])->name('domisili-luar-kota.return');

        Route::get('/umat-meninggal', [UmatMeninggalController::class, 'index'])->name('umat-meninggal.index');
        Route::post('/umat-meninggal', [UmatMeninggalController::class, 'store'])->name('umat-meninggal.store');
        Route::put('/umat-meninggal/{umatMeninggal}', [UmatMeninggalController::class, 'update'])->name('umat-meninggal.update');
        Route::delete('/umat-meninggal/{umatMeninggal}', [UmatMeninggalController::class, 'destroy'])->name('umat-meninggal.destroy');

        Route::get('/umat-pindah', [UmatPindahController::class, 'index'])->name('umat-pindah.index');
        Route::post('/umat-pindah', [UmatPindahController::class, 'store'])->name('umat-pindah.store');
        Route::put('/umat-pindah/{umatPindah}', [UmatPindahController::class, 'update'])->name('umat-pindah.update');
        Route::delete('/umat-pindah/{umatPindah}', [UmatPindahController::class, 'destroy'])->name('umat-pindah.destroy');

        Route::get('/pindah-agama', [UmatPindahAgamaController::class, 'index'])->name('pindah-agama.index');
        Route::post('/pindah-agama', [UmatPindahAgamaController::class, 'store'])->name('pindah-agama.store');
        Route::put('/pindah-agama/{umatPindahAgama}', [UmatPindahAgamaController::class, 'update'])->name('pindah-agama.update');
        Route::delete('/pindah-agama/{umatPindahAgama}', [UmatPindahAgamaController::class, 'destroy'])->name('pindah-agama.destroy');

        Route::get('/reports/umat/pdf', [ReportController::class, 'umatPdf'])->name('reports.umat.pdf');
        Route::get('/reports/umat/excel', [ReportController::class, 'umatExcel'])->name('reports.umat.excel');
    });

    // Keuangan (Kas)
    Route::middleware('perm:kas')->group(function (): void {
        Route::get('/kas', [KasController::class, 'index'])->name('kas.index');
        Route::get('/kas/{kasTransaction}/bukti', [MediaController::class, 'kasBukti'])->name('kas.bukti');
        Route::post('/kas', [KasController::class, 'store'])->name('kas.store');
        Route::put('/kas/{kasTransaction}', [KasController::class, 'update'])->name('kas.update');
        Route::delete('/kas/{kasTransaction}', [KasController::class, 'destroy'])->name('kas.destroy');

        Route::get('/reports/kas/pdf', [ReportController::class, 'kasPdf'])->name('reports.kas.pdf');
        Route::get('/reports/kas/excel', [ReportController::class, 'kasExcel'])->name('reports.kas.excel');
    });

    // Pengaturan Website (CMS)
    Route::middleware('perm:cms')->prefix('cms')->name('cms.')->group(function (): void {
        Route::get('/landing-page', [CmsLandingController::class, 'edit'])->name('landing-page');
        Route::post('/landing-page', [CmsLandingController::class, 'update'])->name('landing-page.update');

        Route::get('/jadwal', [CmsJadwalController::class, 'index'])->name('jadwal.index');
        Route::post('/jadwal', [CmsJadwalController::class, 'store'])->name('jadwal.store');
        Route::put('/jadwal/{massSchedule}', [CmsJadwalController::class, 'update'])->name('jadwal.update');
        Route::delete('/jadwal/{massSchedule}', [CmsJadwalController::class, 'destroy'])->name('jadwal.destroy');

        Route::get('/galeri', [CmsGaleriController::class, 'index'])->name('galeri.index');
        Route::post('/galeri', [CmsGaleriController::class, 'store'])->name('galeri.store');
        Route::put('/galeri/{galleryItem}', [CmsGaleriController::class, 'update'])->name('galeri.update');
        Route::delete('/galeri/{galleryItem}', [CmsGaleriController::class, 'destroy'])->name('galeri.destroy');
    });

    // Manajemen Pengguna
    Route::middleware('perm:users')->group(function (): void {
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    });
});
