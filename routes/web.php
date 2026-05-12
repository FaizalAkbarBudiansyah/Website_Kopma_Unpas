<?php

use Illuminate\Support\Facades\Route;

// Beranda
Route::get('/', function () {
    return view('pages.beranda');
})->name('beranda');

// Tentang
Route::get('/profil', function () {
    return view('pages.profil');
})->name('profil');

Route::get('/visi-misi', function () {
    return view('pages.visi-misi');
})->name('visi-misi');

// Unit Usaha
Route::get('/unit-usaha', function () {
    $data = \App\Models\UnitUsaha::orderBy('urutan')->get();
    return view('pages.unit-usaha', compact('data'));
})->name('unit-usaha');

// Kegiatan
Route::get('/kegiatan', function () {
    $data = \App\Models\Kegiatan::orderBy('tanggal', 'desc')->get();
    $kategori = \App\Models\Kegiatan::select('kategori')->distinct()->get();
    return view('pages.kegiatan', compact('data', 'kategori'));
})->name('kegiatan');

Route::get('/kegiatan/{kegiatan}', function (\App\Models\Kegiatan $kegiatan) {
    $kegiatan->load('fotos');
    return view('pages.kegiatan-detail', compact('kegiatan'));
})->name('kegiatan.detail');

// Kepengurusan publik
Route::get('/kepengurusan', function () {
    $data = \App\Models\Kepengurusan::orderBy('tahun', 'desc')->get();
    return view('pages.kepengurusan', compact('data'));
})->name('kepengurusan');

Route::get('/kepengurusan/{kepengurusan}', function (\App\Models\Kepengurusan $kepengurusan) {
    $kepengurusan->load('pengurus');
    return view('pages.kepengurusan-detail', compact('kepengurusan'));
})->name('kepengurusan.detail');

// Kritik & Saran
Route::get('/kritik-saran', function () {
    return view('pages.kritik-saran');
})->name('kritik-saran');

// Form Anggota - halaman pilihan utama
Route::get('/form-anggota', [App\Http\Controllers\FormAnggotaController::class, 'index'])->name('form.anggota');

// Pendaftaran Anggota Baru
Route::get('/form-anggota/baru', [App\Http\Controllers\FormAnggotaController::class, 'formAnggotaBaru'])->name('form.anggota.baru');
Route::post('/form-anggota/baru', [App\Http\Controllers\FormAnggotaController::class, 'storeAnggotaBaru'])->name('form.anggota.baru.store');

// Registrasi Ulang
Route::get('/form-anggota/registrasi-ulang', [App\Http\Controllers\FormAnggotaController::class, 'formRegistrasiUlang'])->name('form.registrasi.ulang');
Route::post('/form-anggota/registrasi-ulang', [App\Http\Controllers\FormAnggotaController::class, 'storeRegistrasiUlang'])->name('form.registrasi.ulang.store');

// Validasi Pendaftaran
Route::get('/form-anggota/validasi', [App\Http\Controllers\FormAnggotaController::class, 'formValidasi'])->name('form.validasi');
Route::post('/form-anggota/validasi', [App\Http\Controllers\FormAnggotaController::class, 'storeValidasi'])->name('form.validasi.store');

// Tim Komisariat
Route::get('/form-anggota/tim-komisariat', [App\Http\Controllers\FormAnggotaController::class, 'formTimKomisariat'])->name('form.tim.komisariat');
Route::post('/form-anggota/tim-komisariat', [App\Http\Controllers\FormAnggotaController::class, 'storeTimKomisariat'])->name('form.tim.komisariat.store');

// PBC
Route::get('/form-anggota/pbc', [App\Http\Controllers\FormAnggotaController::class, 'formPbc'])->name('form.pbc');
Route::post('/form-anggota/pbc', [App\Http\Controllers\FormAnggotaController::class, 'storePbc'])->name('form.pbc.store');

Route::get('/kritik-saran', [App\Http\Controllers\KritikSaranController::class, 'index'])->name('kritik-saran');
Route::post('/kritik-saran', [App\Http\Controllers\KritikSaranController::class, 'store'])->name('kritik-saran.store');

// Admin routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () {
        return redirect()->route('admin.kepengurusan.index');
    });
    Route::resource('kepengurusan', \App\Http\Controllers\Admin\KepengurusanController::class);
    Route::post('kepengurusan/{kepengurusan}/pengurus', [\App\Http\Controllers\Admin\KepengurusanController::class, 'storePengurus'])->name('kepengurusan.pengurus.store');
    Route::delete('pengurus/{pengurus}', [\App\Http\Controllers\Admin\KepengurusanController::class, 'destroyPengurus'])->name('pengurus.destroy');
    Route::resource('unit-usaha', \App\Http\Controllers\Admin\UnitUsahaController::class);
    Route::resource('kegiatan', \App\Http\Controllers\Admin\KegiatanController::class);
    Route::delete('kegiatan-foto/{foto}', [\App\Http\Controllers\Admin\KegiatanController::class, 'destroyFoto'])->name('kegiatan.foto.destroy');
    Route::get('pendaftaran/anggota', [\App\Http\Controllers\Admin\PendaftaranController::class, 'anggota'])->name('pendaftaran.anggota');
    Route::get('pendaftaran/tim-komisariat', [\App\Http\Controllers\Admin\PendaftaranController::class, 'timKomisariat'])->name('pendaftaran.tim-komisariat');
    Route::get('pendaftaran/pbc', [\App\Http\Controllers\Admin\PendaftaranController::class, 'pbc'])->name('pendaftaran.pbc');
    Route::patch('pendaftaran/{pendaftaran}/status', [\App\Http\Controllers\Admin\PendaftaranController::class, 'updateStatus'])->name('pendaftaran.update-status');
    Route::delete('pendaftaran/anggota/{pendaftaran}', [\App\Http\Controllers\Admin\PendaftaranController::class, 'destroyAnggota'])->name('pendaftaran.anggota.destroy');
    Route::delete('pendaftaran/komisariat/{pendaftaran}', [\App\Http\Controllers\Admin\PendaftaranController::class, 'destroyTimKomisariat'])->name('pendaftaran.komisariat.destroy');
    Route::delete('pendaftaran/pbc/{pendaftaran}', [\App\Http\Controllers\Admin\PendaftaranController::class, 'destroyPbc'])->name('pendaftaran.pbc.destroy');
    Route::get('kritik-saran', [\App\Http\Controllers\Admin\KritikSaranController::class, 'index'])->name('kritik-saran.index');
    Route::get('kritik-saran/{kritikSaran}', [\App\Http\Controllers\Admin\KritikSaranController::class, 'show'])->name('kritik-saran.show');
    Route::delete('kritik-saran/{kritikSaran}', [\App\Http\Controllers\Admin\KritikSaranController::class, 'destroy'])->name('kritik-saran.destroy');
    Route::patch('kritik-saran/{kritikSaran}/status', [\App\Http\Controllers\Admin\KritikSaranController::class, 'updateStatus'])->name('kritik-saran.status');
    });
