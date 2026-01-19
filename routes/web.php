<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\GuruBkController;
use App\Http\Controllers\BidangKonselingController;
use App\Http\Controllers\KomponenLayananController;
use App\Http\Controllers\JenisLayananController;
use App\Http\Controllers\FungsiLayananController;
use App\Http\Controllers\TindakLanjutController;
use App\Http\Controllers\KonselingController;
use Spatie\Sitemap\SitemapGenerator;

Route::get('/generate-sitemap', function () {
    SitemapGenerator::create('https://halobeka.com')
        ->writeToFile(public_path('sitemap.xml'));

    return 'Sitemap generated successfully!';
});


Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'showLoginForm'])->name('login');
    Route::get('/login', [AuthController::class, 'showLoginForm']);
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 🔹 Dashboard umum (tanpa role)
Route::middleware('auth')->get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');


Route::middleware('auth')->group(function () {
    Route::get('/siswa', [SiswaController::class, 'index'])->name('siswa.index');
    Route::get('/siswa/data', [SiswaController::class, 'getData'])->name('siswa.data');
    // Route::resource('siswa', SiswaController::class);
    Route::get('/siswa/create', [SiswaController::class, 'create'])->name('siswa.create');
    Route::post('/siswa/store', [SiswaController::class, 'store'])->name('siswa.store');
    Route::get('/siswa/{nis}/edit', [SiswaController::class, 'edit'])->name('siswa.edit');
     Route::get('/siswa/{nis}/detail', [SiswaController::class, 'detail'])->name('siswa.detail');
    Route::put('/siswa/{nis}', [SiswaController::class, 'update'])->name('siswa.update');
    Route::put('/siswa/delete/{nis}', [SiswaController::class, 'delete'])->name('siswa.delete');
    Route::post('/siswa/import', [SiswaController::class, 'import'])
    ->name('siswa.import');


    Route::get('/guru', [GuruBkController::class, 'index'])->name('guru.index');
    Route::get('/guru/data', [GuruBkController::class, 'getData'])->name('guru.data');
    // Route::resource('siswa', SiswaController::class); 
    Route::get('/guru/create', [GuruBkController::class, 'create'])->name('guru.create');
    Route::post('/guru/store', [GuruBkController::class, 'store'])->name('guru.store');
    Route::get('/guru/{nip}/edit', [GuruBkController::class, 'edit'])->name('guru.edit');
    Route::put('/guru/{nip}', [GuruBkController::class, 'update'])->name('guru.update');
    Route::put('/guru/delete/{nip}', [GuruBkController::class, 'delete'])->name('guru.delete');

     Route::get('/bidang-konseling', [BidangKonselingController::class, 'index'])->name('bidang-konseling.index');
    Route::get('/bidang-konseling/data', [BidangKonselingController::class, 'getData'])->name('bidang-konseling.data');
    // Route::resource('siswa', SiswaController::class);
    Route::get('/bidang-konseling/create', [BidangKonselingController::class, 'create'])->name('bidang-konseling.create');
    Route::post('/bidang-konseling/store', [BidangKonselingController::class, 'store'])->name('bidang-konseling.store');
    Route::get('/bidang-konseling/{id}/edit', [BidangKonselingController::class, 'edit'])->name('bidang-konseling.edit');
    Route::put('/bidang-konseling/{id}', [BidangKonselingController::class, 'update'])->name('bidang-konseling.update');
    Route::put('/bidang-konseling/delete/{id}', [BidangKonselingController::class, 'delete'])->name('bidang-konseling.delete');
    
     Route::get('/komponen-layanan', [KomponenLayananController::class, 'index'])->name('komponen-layanan.index');
    Route::get('/komponen-layanan/data', [KomponenLayananController::class, 'getData'])->name('komponen-layanan.data');
    // Route::resource('siswa', SiswaController::class);
    Route::get('/komponen-layanan/create', [KomponenLayananController::class, 'create'])->name('komponen-layanan.create');
    Route::post('/komponen-layanan/store', [KomponenLayananController::class, 'store'])->name('komponen-layanan.store');
    Route::get('/komponen-layanan/{id}/edit', [KomponenLayananController::class, 'edit'])->name('komponen-layanan.edit');
    Route::put('/komponen-layanan/{id}', [KomponenLayananController::class, 'update'])->name('komponen-layanan.update');
    Route::put('/komponen-layanan/delete/{id}', [KomponenLayananController::class, 'delete'])->name('komponen-layanan.delete');

     Route::get('/jenis-layanan', [JenisLayananController::class, 'index'])->name('jenis-layanan.index');
    Route::get('/jenis-layanan/data', [JenisLayananController::class, 'getData'])->name('jenis-layanan.data');
    // Route::resource('siswa', SiswaController::class);
    Route::get('/jenis-layanan/create', [JenisLayananController::class, 'create'])->name('jenis-layanan.create');
    Route::post('/jenis-layanan/store', [JenisLayananController::class, 'store'])->name('jenis-layanan.store');
    Route::get('/jenis-layanan/{id}/edit', [JenisLayananController::class, 'edit'])->name('jenis-layanan.edit');
    Route::put('/jenis-layanan/{id}', [JenisLayananController::class, 'update'])->name('jenis-layanan.update');
    Route::put('/jenis-layanan/delete/{id}', [JenisLayananController::class, 'delete'])->name('jenis-layanan.delete');

    
     Route::get('/fungsi-layanan', [FungsiLayananController::class, 'index'])->name('fungsi-layanan.index');
    Route::get('/fungsi-layanan/data', [FungsiLayananController::class, 'getData'])->name('fungsi-layanan.data');
    // Route::resource('siswa', SiswaController::class);
    Route::get('/fungsi-layanan/create', [FungsiLayananController::class, 'create'])->name('fungsi-layanan.create');
    Route::post('/fungsi-layanan/store', [FungsiLayananController::class, 'store'])->name('fungsi-layanan.store');
    Route::get('/fungsi-layanan/{id}/edit', [FungsiLayananController::class, 'edit'])->name('fungsi-layanan.edit');
    Route::put('/fungsi-layanan/{id}', [FungsiLayananController::class, 'update'])->name('fungsi-layanan.update');
    Route::put('/fungsi-layanan/delete/{id}', [FungsiLayananController::class, 'delete'])->name('fungsi-layanan.delete');

     Route::get('/tindak-lanjut', [TindakLanjutController::class, 'index'])->name('tindak-lanjut.index');
    Route::get('/tindak-lanjut/data', [TindakLanjutController::class, 'getData'])->name('tindak-lanjut.data');
    // Route::resource('siswa', SiswaController::class);
    Route::get('/tindak-lanjut/create', [TindakLanjutController::class, 'create'])->name('tindak-lanjut.create');
    Route::post('/tindak-lanjut/store', [TindakLanjutController::class, 'store'])->name('tindak-lanjut.store');
    Route::get('/tindak-lanjut/{id}/edit', [TindakLanjutController::class, 'edit'])->name('tindak-lanjut.edit');
    Route::put('/tindak-lanjut/{id}', [TindakLanjutController::class, 'update'])->name('tindak-lanjut.update');
    Route::put('/tindak-lanjut/delete/{id}', [TindakLanjutController::class, 'delete'])->name('tindak-lanjut.delete');

     Route::get('/daftar-konseling', [KonselingController::class, 'index'])->name('daftar-konseling.index');
    Route::get('/daftar-konseling/data', [KonselingController::class, 'getData'])->name('daftar-konseling.data');
    Route::get('/daftar-konseling/form-data', [KonselingController::class, 'formData'])->name('daftar-konseling.form-data');
     Route::get('/daftar-konseling/form-edit', [KonselingController::class, 'formEdit'])->name('daftar-konseling.form-edit');
    Route::post('/daftar-konseling/store', [KonselingController::class, 'store'])->name('daftar-konseling.store');
     Route::get('/daftar-konseling/{id}/edit', [KonselingController::class, 'edit'])->name('daftar-konseling.edit');
     Route::put('/daftar-konseling/{id}', [KonselingController::class, 'update'])->name('daftar-konseling.update');
     Route::put('/daftar-konseling/delete/{id}', [KonselingController::class, 'delete'])->name('daftar-konseling.delete');
     Route::post('/daftar-konseling/bulk-delete', [KonselingController::class, 'bulkDelete'])
    ->name('daftar-konseling.bulk-delete');


});