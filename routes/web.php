<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\PengaturanController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Admin\DataGuruController;
use App\Http\Controllers\Admin\DataSiswaController;
use App\Http\Controllers\Admin\DataKelasController;
use App\Http\Controllers\Admin\DataMataPelajaranController;
use App\Http\Controllers\Admin\PeriodeAkademikController;
use App\Http\Controllers\Admin\JadwalPelajaranController;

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

        // Data Guru
        Route::get('/data-guru', [DataGuruController::class, 'index'])
            ->name('data-guru');

        Route::post('/data-guru', [DataGuruController::class, 'store'])
            ->name('data-guru.store');

        Route::put('/data-guru/{guru}', [DataGuruController::class, 'update'])
            ->name('data-guru.update');

        Route::delete('/data-guru/{guru}', [DataGuruController::class, 'destroy'])
            ->name('data-guru.destroy');

        // Data Siswa
        Route::get('/data-siswa', [DataSiswaController::class, 'index'])
            ->name('data-siswa');

        Route::post('/data-siswa', [DataSiswaController::class, 'store'])
            ->name('data-siswa.store');

        Route::put('/data-siswa/{siswa}', [DataSiswaController::class, 'update'])
            ->name('data-siswa.update');

        // Data Kelas
        Route::get('/data-kelas', [DataKelasController::class, 'index'])
            ->name('data-kelas');

        Route::post('/data-kelas', [DataKelasController::class, 'store'])
            ->name('data-kelas.store');

        Route::put('/data-kelas/{kelas}', [DataKelasController::class, 'update'])
            ->name('data-kelas.update');

        // Data Mata Pelajaran
        Route::get('/mata-pelajaran', [DataMataPelajaranController::class, 'index'])
            ->name('mata-pelajaran');

        Route::post('/mata-pelajaran', [DataMataPelajaranController::class, 'store'])
            ->name('mata-pelajaran.store');

        Route::put('/mata-pelajaran/{mapel}', [DataMataPelajaranController::class, 'update'])
            ->name('mata-pelajaran.update');

        // Periode Akademik
        Route::get('/periode-akademik', [PeriodeAkademikController::class, 'index'])
            ->name('periode-akademik');

        Route::post('/periode-akademik', [PeriodeAkademikController::class, 'store'])
            ->name('periode-akademik.store');

        Route::put('/periode-akademik/{periode}', [PeriodeAkademikController::class, 'update'])
            ->name('periode-akademik.update');

        Route::patch('/periode-akademik/{periode}/aktifkan', [PeriodeAkademikController::class, 'activate'])
            ->name('periode-akademik.activate');

        Route::delete('/periode-akademik/{periode}', [PeriodeAkademikController::class, 'destroy'])
            ->name('periode-akademik.destroy');

        // Jadwal Pelajaran
        Route::get('/jadwal-pelajaran', [JadwalPelajaranController::class, 'index'])
            ->name('jadwal-pelajaran');

        Route::post('/jadwal-pelajaran', [JadwalPelajaranController::class, 'store'])
            ->name('jadwal-pelajaran.store');

        Route::put('/jadwal-pelajaran/{jadwal}', [JadwalPelajaranController::class, 'update'])
            ->name('jadwal-pelajaran.update');

        Route::delete('/jadwal-pelajaran/{jadwal}', [JadwalPelajaranController::class, 'destroy'])
            ->name('jadwal-pelajaran.destroy');

        // QR Code Kelas
        Route::get('/qr-code-kelas', function () {
            return view('admin.qr-code-kelas');
        })->name('qr-code-kelas');

        // Pengaturan
        Route::get('/pengaturan', [PengaturanController::class, 'index'])
            ->name('pengaturan');

        Route::put('/pengaturan/profil', [PengaturanController::class, 'updateProfil'])
            ->name('pengaturan.profil');

        Route::put('/pengaturan/password', [PengaturanController::class, 'updatePassword'])
            ->name('pengaturan.password');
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

        // Pengaturan Guru
        Route::get('/pengaturan', function () {
            return view('guru.pengaturan');
        })->name('pengaturan');

        Route::put('/pengaturan/password', function (Request $request) {
            $request->validate([
                'current_password' => ['required', 'current_password'],
                'password' => ['required', 'string', 'min:8', 'confirmed'],
            ]);

            $request->user()->update([
                'password' => Hash::make($request->password),
            ]);

            return back()->with('status', 'Password berhasil diperbarui.');
        })->name('pengaturan.password');
    });

// Halaman Guru Piket
Route::middleware(['auth', 'role:Guru Piket'])
    ->prefix('guru-piket')
    ->name('guru-piket.')
    ->group(function () {

        Route::get('/dashboard', function () {
            return view('guru-piket.dashboard');
        })->name('dashboard');

        Route::get('/informasi-guru-izin', function () {
            return view('guru-piket.informasi-guru-izin');
        })->name('informasi-guru-izin');

        Route::get('/jadwal-kelas-terdampak', function () {
            return view('guru-piket.jadwal-kelas-terdampak');
        })->name('jadwal-kelas-terdampak');

        // Pengaturan Guru Piket
        Route::get('/pengaturan', function () {
            return view('guru-piket.pengaturan');
        })->name('pengaturan');

        Route::put('/pengaturan/password', function (Request $request) {
            $request->validate([
                'current_password' => ['required', 'current_password'],
                'password' => ['required', 'string', 'min:8', 'confirmed'],
            ]);

            $request->user()->update([
                'password' => Hash::make($request->password),
            ]);

            return back()->with('status', 'Password berhasil diperbarui.');
        })->name('pengaturan.password');
    });

// Halaman khusus Wali Kelas
Route::middleware(['auth', 'role:Guru', 'wali-kelas'])
    ->prefix('wali-kelas')
    ->name('wali-kelas.')
    ->group(function () {

        Route::get('/dashboard', function () {
            return view('wali-kelas.dashboard');
        })->name('dashboard');

        Route::get('/monitoring-kelas', function () {
            return view('wali-kelas.monitoring-kelas');
        })->name('monitoring-kelas');

        Route::get('/jurnal-kelas', function () {
            return view('wali-kelas.jurnal-kelas');
        })->name('jurnal-kelas');

        // Pengaturan Wali Kelas
        Route::get('/pengaturan', function () {
            return view('wali-kelas.pengaturan');
        })->name('pengaturan');

        Route::put('/pengaturan/password', function (Request $request) {
            $request->validate([
                'current_password' => ['required', 'current_password'],
                'password' => ['required', 'string', 'min:8', 'confirmed'],
            ]);

            $request->user()->update([
                'password' => Hash::make($request->password),
            ]);

            return back()->with('status', 'Password berhasil diperbarui.');
        })->name('pengaturan.password');
    });