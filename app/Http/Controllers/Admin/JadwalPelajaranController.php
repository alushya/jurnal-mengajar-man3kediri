<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JadwalPelajaran;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\PeriodeAkademik;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class JadwalPelajaranController extends Controller
{
    public function index()
    {
        $jadwal = JadwalPelajaran::with([
            'guru.pengguna',
            'kelas',
            'mataPelajaran',
            'periodeAkademik',
        ])
        ->orderByRaw("
            FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu')
        ")
        ->orderBy('jam_mulai')
        ->get();

        $jadwalList = $jadwal->map(function ($item) {
            return [
                'id' => $item->id_jadwal,
                'id_guru' => $item->id_guru,
                'id_kelas' => $item->id_kelas,
                'id_mapel' => $item->id_mapel,
                'id_periode' => $item->id_periode,
                'hari' => $item->hari,
                'jam_ke' => $item->jam_ke,
                'mulai' => substr($item->jam_mulai, 0, 5),
                'selesai' => substr($item->jam_selesai, 0, 5),
                'kelas' => $item->kelas->nama_kelas ?? '-',
                'mapel' => $item->mataPelajaran->nama_mapel ?? '-',
                'guru' => $item->guru->nama_guru ?? '-',
                'periode' => $item->periodeAkademik
                    ? $item->periodeAkademik->tahun_ajaran . ' ' .
                      $item->periodeAkademik->semester
                    : '-',
            ];
        });

        $guruOptions = Guru::whereHas('pengguna', function ($query) {
            $query->where('status_akun', 'Aktif');
        })
        ->orderBy('nama_guru')
        ->get();

        $kelasOptions = Kelas::where('status_kelas', 'Aktif')
            ->orderBy('nama_kelas')
            ->get();

        $mapelOptions = MataPelajaran::where('status_mapel', 'Aktif')
            ->orderBy('nama_mapel')
            ->get();

        $periodeOptions = PeriodeAkademik::where('status_periode', 'Aktif')
            ->orderByDesc('tahun_ajaran')
            ->get();

        $periodeAktif = $periodeOptions->first();

        $periodeLabel = $periodeAktif
            ? 'Periode Aktif: ' . $periodeAktif->tahun_ajaran .
              ' — ' . $periodeAktif->semester
            : 'Belum ada periode aktif';

        return view('admin.jadwal-pelajaran', compact(
            'jadwalList',
            'guruOptions',
            'kelasOptions',
            'mapelOptions',
            'periodeOptions',
            'periodeLabel'
        ));
    }

    public function store(Request $request)
    {
        $data = $this->validateJadwal($request);

        $this->checkBentrok($data);

        JadwalPelajaran::create([
            'id_guru' => $data['id_guru'],
            'id_kelas' => $data['id_kelas'],
            'id_mapel' => $data['id_mapel'],
            'id_periode' => $data['id_periode'],
            'hari' => $data['hari'],
            'jam_mulai' => $this->formatWaktu($data['jam_mulai']),
            'jam_selesai' => $this->formatWaktu($data['jam_selesai']),
            'jam_ke' => $data['jam_ke'],
        ]);

        return redirect()
            ->route('admin.jadwal-pelajaran')
            ->with('success', 'Jadwal pelajaran berhasil ditambahkan.');
    }

    public function update(Request $request, JadwalPelajaran $jadwal)
    {
        $data = $this->validateJadwal($request);

        $this->checkBentrok($data, $jadwal->id_jadwal);

        $jadwal->update([
            'id_guru' => $data['id_guru'],
            'id_kelas' => $data['id_kelas'],
            'id_mapel' => $data['id_mapel'],
            'id_periode' => $data['id_periode'],
            'hari' => $data['hari'],
            'jam_mulai' => $this->formatWaktu($data['jam_mulai']),
            'jam_selesai' => $this->formatWaktu($data['jam_selesai']),
            'jam_ke' => $data['jam_ke'],
        ]);

        return redirect()
            ->route('admin.jadwal-pelajaran')
            ->with('success', 'Jadwal pelajaran berhasil diperbarui.');
    }

    public function destroy(JadwalPelajaran $jadwal)
    {
        if (
            $jadwal->sesiKbm()->exists() ||
            $jadwal->pengajuanIzin()->exists()
        ) {
            return redirect()
                ->route('admin.jadwal-pelajaran')
                ->with('error', 'Jadwal tidak dapat dihapus karena sudah memiliki data KBM atau pengajuan izin.');
        }

        $jadwal->delete();

        return redirect()
            ->route('admin.jadwal-pelajaran')
            ->with('success', 'Jadwal pelajaran berhasil dihapus.');
    }

    private function validateJadwal(Request $request): array
    {
        $data = $request->validate([
            'id_guru' => ['required', 'integer', 'exists:guru,id_guru'],
            'id_kelas' => ['required', 'integer', 'exists:kelas,id_kelas'],
            'id_mapel' => ['required', 'integer', 'exists:mata_pelajaran,id_mapel'],
            'id_periode' => ['required', 'integer', 'exists:periode_akademik,id_periode'],
            'hari' => ['required', 'in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu'],
            'jam_ke' => ['required', 'string', 'max:30'],
            'jam_mulai' => ['required', 'regex:/^(?:[01]\d|2[0-3])\.[0-5]\d$/'],
            'jam_selesai' => ['required', 'regex:/^(?:[01]\d|2[0-3])\.[0-5]\d$/'],
        ], [
            'id_guru.required' => 'Guru pengajar wajib dipilih.',
            'id_kelas.required' => 'Kelas wajib dipilih.',
            'id_mapel.required' => 'Mata pelajaran wajib dipilih.',
            'id_periode.required' => 'Periode akademik wajib dipilih.',
            'jam_mulai.regex' => 'Format jam mulai harus HH.MM, contoh 07.00.',
            'jam_selesai.regex' => 'Format jam selesai harus HH.MM, contoh 08.30.',
        ]);

        // Pastikan guru memiliki akun aktif.
        $guruAktif = Guru::where('id_guru', $data['id_guru'])
            ->whereHas('pengguna', function ($query) {
                $query->where('status_akun', 'Aktif');
            })
            ->exists();

        if (!$guruAktif) {
            throw ValidationException::withMessages([
                'id_guru' => 'Guru yang dipilih tidak aktif.',
            ]);
        }

        if (!Kelas::where('id_kelas', $data['id_kelas'])
            ->where('status_kelas', 'Aktif')->exists()) {
            throw ValidationException::withMessages([
                'id_kelas' => 'Kelas yang dipilih tidak aktif.',
            ]);
        }

        if (!MataPelajaran::where('id_mapel', $data['id_mapel'])
            ->where('status_mapel', 'Aktif')->exists()) {
            throw ValidationException::withMessages([
                'id_mapel' => 'Mata pelajaran yang dipilih tidak aktif.',
            ]);
        }

        if (!PeriodeAkademik::where('id_periode', $data['id_periode'])
            ->where('status_periode', 'Aktif')->exists()) {
            throw ValidationException::withMessages([
                'id_periode' => 'Periode akademik yang dipilih tidak aktif.',
            ]);
        }

        if (
            $this->formatWaktu($data['jam_selesai']) <=
            $this->formatWaktu($data['jam_mulai'])
        ) {
            throw ValidationException::withMessages([
                'jam_selesai' => 'Jam selesai harus lebih besar dari jam mulai.',
            ]);
        }

        return $data;
    }

    private function checkBentrok(array $data, ?int $excludeId = null): void
    {
        $mulai = $this->formatWaktu($data['jam_mulai']);
        $selesai = $this->formatWaktu($data['jam_selesai']);

        $bentrok = JadwalPelajaran::where('hari', $data['hari'])
            ->where('id_periode', $data['id_periode'])
            ->where('jam_mulai', '<', $selesai)
            ->where('jam_selesai', '>', $mulai)
            ->when($excludeId, function ($query) use ($excludeId) {
                $query->where('id_jadwal', '!=', $excludeId);
            })
            ->where(function ($query) use ($data) {
                $query->where('id_guru', $data['id_guru'])
                    ->orWhere('id_kelas', $data['id_kelas']);
            })
            ->exists();

        if ($bentrok) {
            throw ValidationException::withMessages([
                'jam_mulai' => 'Jadwal bentrok. Guru atau kelas sudah memiliki jadwal pada waktu tersebut.',
            ]);
        }
    }

    private function formatWaktu(string $waktu): string
    {
        return str_replace('.', ':', $waktu) . ':00';
    }
}