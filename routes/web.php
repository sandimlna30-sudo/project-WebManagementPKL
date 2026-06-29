<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\JurnalController;
use App\Http\Controllers\TugasController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\DashboardKoordinatorController;
use App\Http\Controllers\DokumenController;
use App\Http\Controllers\AdministrasiController;
use App\Http\Controllers\DashboardGuruController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\GuruController;
use App\Models\Komentar;
use App\Models\Siswa;
use Illuminate\Support\Facades\Auth;



Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Route untuk Absensi
Route::middleware(['auth'])->group(function () {
    Route::resource('absensi', AbsensiController::class);
});

// Route untuk Jurnal
Route::middleware(['auth'])->group(function () {
    Route::resource('jurnal', JurnalController::class);
});

// Route untuk Tugas
Route::middleware(['auth'])->group(function () {
    // Siswa
    Route::get('/tugas-siswa', [TugasController::class, 'indexSiswa'])->name('tugas.siswa');
    Route::put('/tugas/update-status/{id}', [TugasController::class, 'updateStatus'])->name('tugas.updateStatus');
    
    // Pembimbing
    Route::get('/tugas-pembimbing', [TugasController::class, 'indexPembimbing'])->name('tugas.pembimbing');
    Route::get('/tugas/create', [TugasController::class, 'create'])->name('tugas.create');
    Route::post('/tugas', [TugasController::class, 'store'])->name('tugas.store');
    Route::get('/tugas/{id}/edit', [TugasController::class, 'edit'])->name('tugas.edit');
    Route::put('/tugas/{id}', [TugasController::class, 'update'])->name('tugas.update');
    Route::delete('/tugas/{id}', [TugasController::class, 'destroy'])->name('tugas.destroy');
});

Route::middleware(['auth'])->group(function () {
    Route::resource('dokumen', DokumenController::class);
    Route::get('/dokumen/download/{id}', [DokumenController::class, 'download'])->name('dokumen.download');
});

Route::middleware(['auth'])->group(function () {
    // Validasi absensi oleh pembimbing
    Route::get('/absensi-pembimbing', [AbsensiController::class, 'indexPembimbing'])->name('absensi.pembimbing');
    Route::put('/absensi/validasi/{id}', [AbsensiController::class, 'validasi'])->name('absensi.validasi');
});

Route::middleware(['auth'])->group(function () {
    // Jurnal untuk siswa
    Route::resource('jurnal', JurnalController::class);
    
    // Verifikasi jurnal oleh pembimbing
    Route::get('/jurnal-pembimbing', [JurnalController::class, 'indexPembimbing'])->name('jurnal.pembimbing');
    Route::put('/jurnal/verifikasi/{id}', [JurnalController::class, 'verifikasi'])->name('jurnal.verifikasi');
});

Route::middleware(['auth'])->group(function () {
    // Laporan (Pembimbing)
    Route::resource('/laporan', LaporanController::class);
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    
    // Laporan untuk Guru
    Route::get('/laporan-guru', [LaporanController::class, 'indexGuru'])->name('laporan.guru');
});

Route::middleware(['auth'])->group(function () {
    Route::resource('dokumen', DokumenController::class);
    Route::get('/dokumen/download/{id}', [DokumenController::class, 'download'])->name('dokumen.download');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard-koordinator', [DashboardKoordinatorController::class, 'index'])->name('dashboard.koordinator');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard-guru', [DashboardGuruController::class, 'index'])->name('dashboard.guru');
});

Route::get('/dashboard-siswa', function () {
    return view('dashboard_siswa');
})->middleware(['auth'])->name('dashboard.siswa');

Route::middleware(['auth'])->group(function () {
    Route::resource('administrasi', AdministrasiController::class);
});

Route::middleware(['auth'])->group(function () {
    // Jadwal untuk Koordinator/Guru
    Route::resource('jadwal', JadwalController::class);
    
    // Jadwal untuk Siswa
    Route::get('/jadwal-siswa', [JadwalController::class, 'siswaIndex'])->name('jadwal.siswa');
});

// Route untuk Profile dan Siswa
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // CRUD Siswa
    Route::resource('siswa', SiswaController::class);
    
    // Test route (pastikan TestController ada)
    Route::get('/test', [App\Http\Controllers\TestController::class, 'index']);
});

// Route test sederhana
Route::get('/tes123', function () {
    return 'PROJECT MANAJEMEN PKL';
});

Route::middleware(['auth', 'role:koordinator,pembimbing'])->group(function () {
    Route::get('/absensi-pembimbing', [AbsensiController::class, 'indexPembimbing'])->name('absensi.pembimbing');
    Route::get('/jurnal-pembimbing', [JurnalController::class, 'indexPembimbing'])->name('jurnal.pembimbing');
    Route::get('/tugas-pembimbing', [TugasController::class, 'indexPembimbing'])->name('tugas.pembimbing');
});

Route::delete('/tugas/destroy-multiple', [TugasController::class, 'destroyMultiple'])->name('tugas.destroyMultiple');

Route::middleware(['auth', 'role:koordinator,pembimbing,guru'])->group(function () {
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
});

// CRUD Absensi untuk Koordinator (Backup / Manajemen Penuh)
Route::middleware(['auth', 'role:koordinator'])->group(function () {
    Route::prefix('absensi-koordinator')->name('absensi.koordinator.')->group(function () {
        Route::get('/', [AbsensiController::class, 'indexKoordinator'])->name('index');
        Route::get('/create', [AbsensiController::class, 'createKoordinator'])->name('create');
        Route::post('/', [AbsensiController::class, 'storeKoordinator'])->name('store');
        Route::get('/{id}/edit', [AbsensiController::class, 'editKoordinator'])->name('edit');
        Route::put('/{id}', [AbsensiController::class, 'updateKoordinator'])->name('update');
        Route::delete('/{id}', [AbsensiController::class, 'destroyKoordinator'])->name('destroy');
    });
});

Route::middleware(['auth'])->group(function () {
    Route::middleware(['role:koordinator'])->group(function () {
        Route::resource('user-management', UserManagementController::class);
    });
});

// Tugas untuk Koordinator (Read-Only)
Route::get('/tugas-koordinator', [TugasController::class, 'indexKoordinator'])->name('tugas.koordinator');

// Laporan untuk Koordinator (Read-Only)
Route::get('/laporan-koordinator', [LaporanController::class, 'indexKoordinator'])->name('laporan.koordinator');

Route::middleware(['auth', 'role:guru'])->group(function () {
    Route::get('/rekap-absensi', [GuruController::class, 'rekapAbsensi'])->name('rekap.absensi');
    Route::get('/rekap-jurnal', [GuruController::class, 'rekapJurnal'])->name('rekap.jurnal');
    Route::get('/progres-tugas', [GuruController::class, 'progresTugas'])->name('progres.tugas');
    Route::get('/komentar', [GuruController::class, 'komentar'])->name('komentar');
    Route::post('/komentar', [GuruController::class, 'storeKomentar'])->name('komentar.store');
});

// Untuk Pembimbing - lihat komentar (gunakan LaporanController)
Route::middleware(['auth', 'role:pembimbing'])->group(function () {
    Route::get('/komentar-pembimbing', [LaporanController::class, 'komentarPembimbing'])->name('komentar.pembimbing');
});

// Untuk Guru
Route::middleware(['auth', 'role:guru'])->group(function () {
    Route::get('/komentar', [GuruController::class, 'komentar'])->name('komentar');
    Route::post('/komentar', [GuruController::class, 'storeKomentar'])->name('komentar.store');
});

// Untuk Pembimbing (melihat komentar)
Route::middleware(['auth', 'role:pembimbing'])->group(function () {
    Route::get('/komentar-pembimbing', function () {
        $komentar = Komentar::with(['siswa.pengguna', 'guru'])->orderBy('created_at', 'desc')->get();
        return view('pembimbing.komentar', compact('komentar'));
    })->name('komentar.pembimbing');
});

// Untuk Siswa (melihat komentar yang ditujukan kepadanya)
Route::middleware(['auth', 'role:siswa'])->group(function () {
    Route::get('/komentar-siswa', function () {
        $siswa = Siswa::where('id_pengguna', Auth::id())->first();
        $komentar = Komentar::with(['guru'])
                            ->where('id_siswa', $siswa->id_siswa)
                            ->orderBy('created_at', 'desc')
                            ->get();
        return view('siswa.komentar', compact('komentar'));
    })->name('komentar.siswa');
});

require __DIR__.'/auth.php';