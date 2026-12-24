<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\PengaturanController;

// Login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Pengalihan dashboard berdasarkan role
Route::get('/dashboard', function () {
    $user = auth()->user();

    if ($user->role === 'Admin') {
        return redirect()->route('admin.dashboard');
    }

    if ($user->role === 'Guru') {
        return redirect()->route('guru.dashboard');
    }

    if ($user->role === 'Guru Piket') {
        return redirect()->route('guru-piket.dashboard');
    }

    abort(403, 'Role pengguna tidak dikenali.');
})->middleware('auth')->name('dashboard');

// Halaman Admin
Route::middleware(['auth', 'role:Admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        Route::get('/monitoring-kbm', function () {
            return view('admin.monitoring-kbm');
        })->name('monitoring-kbm');

        Route::get('/jurnal-mengajar', function () {
            return view('admin.jurnal-mengajar');
        })->name('jurnal-mengajar');

        Route::get('/pengajuan-izin', function () {
            return view('admin.pengajuan-izin');
        })->name('pengajuan-izin');

        Route::get('/data-guru', function () {
            return view('admin.data-guru');
        })->name('data-guru');

        Route::get('/data-siswa', function () {
            return view('admin.data-siswa');
        })->name('data-siswa');

        Route::get('/data-kelas', function () {
            return view('admin.data-kelas');
        })->name('data-kelas');

        Route::get('/mata-pelajaran', function () {
            return view('admin.mata-pelajaran');
        })->name('mata-pelajaran');

        Route::get('/periode-akademik', function () {
            return view('admin.periode-akademik');
        })->name('periode-akademik');

        Route::get('/jadwal-pelajaran', function () {
            return view('admin.jadwal-pelajaran');
        })->name('jadwal-pelajaran');

        Route::get('/qr-code-kelas', function () {
            return view('admin.qr-code-kelas');
        })->name('qr-code-kelas');

        Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan');
        Route::put('/pengaturan/profil', [PengaturanController::class, 'updateProfil'])->name('pengaturan.profil');
        Route::put('/pengaturan/password', [PengaturanController::class, 'updatePassword'])->name('pengaturan.password');
    });

// Halaman Guru
Route::middleware(['auth', 'role:Guru'])
    ->prefix('guru')
    ->name('guru.')
    ->group(function () {

        Route::get('/dashboard', function () {
            return view('guru.dashboard');
        })->name('dashboard');

        Route::get('/scan-qr', function () {
            return view('guru.scan-qr');
        })->name('scan-qr');

        Route::get('/jadwal-mengajar', function () {
            return view('guru.jadwal-mengajar');
        })->name('jadwal-mengajar');

        Route::get('/presensi-siswa', function () {
            return view('guru.presensi-siswa');
        })->name('presensi-siswa');

        Route::get('/jurnal-mengajar', function () {
            return view('guru.jurnal-mengajar');
        })->name('jurnal-mengajar');

        Route::get('/pengajuan-izin', function () {
            return view('guru.pengajuan-izin');
        })->name('pengajuan-izin');

        Route::get('/catatan-evaluasi', function () {
            return view('guru.catatan-evaluasi');
        })->name('catatan-evaluasi');

    });

// Halaman Guru Piket
Route::middleware(['auth', 'role:Guru Piket'])
    ->prefix('guru-piket')
    ->name('guru-piket.')
    ->group(function () {

        // Dashboard Guru Piket
        Route::get('/dashboard', function () {
            return view('guru-piket.dashboard');
        })->name('dashboard');

        // Informasi Guru Izin
        Route::get('/informasi-guru-izin', function () {
            return view('guru-piket.informasi-guru-izin');
        })->name('informasi-guru-izin');

        // Jadwal Kelas Terdampak
        Route::get('/jadwal-kelas-terdampak', function () {
            return view('guru-piket.jadwal-kelas-terdampak');
        })->name('jadwal-kelas-terdampak');

    });

// Halaman khusus Wali Kelas
Route::middleware(['auth', 'role:Guru', 'wali-kelas'])
    ->prefix('wali-kelas')
    ->name('wali-kelas.')
    ->group(function () {

        // Dashboard Wali Kelas
        Route::get('/dashboard', function () {
            return view('wali-kelas.dashboard');
        })->name('dashboard');

        // Monitoring Kelas
        Route::get('/monitoring-kelas', function () {
            return view('wali-kelas.monitoring-kelas');
        })->name('monitoring-kelas');

        // Jurnal Kelas
        Route::get('/jurnal-kelas', function () {
            return view('wali-kelas.jurnal-kelas');
        })->name('jurnal-kelas');

    });