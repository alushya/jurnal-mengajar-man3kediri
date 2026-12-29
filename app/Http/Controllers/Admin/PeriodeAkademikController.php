<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PeriodeAkademik;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class PeriodeAkademikController extends Controller
{
    public function index()
    {
        $periodeList = PeriodeAkademik::orderByDesc('tahun_ajaran')
            ->orderBy('semester')
            ->get()
            ->map(function ($periode) {
                return [
                    'id' => $periode->id_periode,
                    'tahun_ajaran' => $periode->tahun_ajaran,
                    'semester' => $periode->semester,
                    'mulai_iso' => $periode->tanggal_mulai->format('Y-m-d'),
                    'selesai_iso' => $periode->tanggal_selesai->format('Y-m-d'),
                    'mulai_label' => $periode->tanggal_mulai->translatedFormat('j F Y'),
                    'selesai_label' => $periode->tanggal_selesai->translatedFormat('j F Y'),
                    'status' => $periode->status_periode,
                ];
            });

        return view('admin.periode-akademik', compact('periodeList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tahun_ajaran' => [
                'required',
                'string',
                'regex:/^\d{4}\/\d{4}$/',
            ],
            'semester' => [
                'required',
                Rule::in(['Ganjil', 'Genap']),
            ],
            'tanggal_mulai' => [
                'required',
                'date',
            ],
            'tanggal_selesai' => [
                'required',
                'date',
                'after_or_equal:tanggal_mulai',
            ],
        ], [
            'tahun_ajaran.regex' => 'Format tahun ajaran harus YYYY/YYYY.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.',
        ]);

        [$tahunAwal, $tahunAkhir] = array_map(
            'intval',
            explode('/', $validated['tahun_ajaran'])
        );

        if ($tahunAkhir !== $tahunAwal + 1) {
            return back()
                ->withErrors([
                    'tahun_ajaran' => 'Tahun ajaran harus berurutan, contoh 2027/2028.'
                ])
                ->withInput();
        }

        $sudahAda = PeriodeAkademik::where(
            'tahun_ajaran',
            $validated['tahun_ajaran']
        )
            ->where('semester', $validated['semester'])
            ->exists();

        if ($sudahAda) {
            return back()
                ->withErrors([
                    'semester' => 'Periode untuk tahun ajaran dan semester tersebut sudah tersedia.'
                ])
                ->withInput();
        }

        $validated['status_periode'] = 'Tidak Aktif';

        PeriodeAkademik::create($validated);

        return redirect()
            ->route('admin.periode-akademik')
            ->with('success', 'Periode akademik berhasil ditambahkan.');
    }

    public function update(Request $request, $periode)
    {
        $dataPeriode = PeriodeAkademik::findOrFail($periode);

        $validated = $request->validate([
            'tahun_ajaran' => [
                'required',
                'string',
                'regex:/^\d{4}\/\d{4}$/',
            ],
            'semester' => [
                'required',
                Rule::in(['Ganjil', 'Genap']),
            ],
            'tanggal_mulai' => [
                'required',
                'date',
            ],
            'tanggal_selesai' => [
                'required',
                'date',
                'after_or_equal:tanggal_mulai',
            ],
        ], [
            'tahun_ajaran.regex' => 'Format tahun ajaran harus YYYY/YYYY.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.',
        ]);

        [$tahunAwal, $tahunAkhir] = array_map(
            'intval',
            explode('/', $validated['tahun_ajaran'])
        );

        if ($tahunAkhir !== $tahunAwal + 1) {
            return back()
                ->withErrors([
                    'tahun_ajaran' => 'Tahun ajaran harus berurutan, contoh 2027/2028.'
                ])
                ->withInput();
        }

        $sudahAda = PeriodeAkademik::where(
            'tahun_ajaran',
            $validated['tahun_ajaran']
        )
            ->where('semester', $validated['semester'])
            ->where('id_periode', '!=', $dataPeriode->id_periode)
            ->exists();

        if ($sudahAda) {
            return back()
                ->withErrors([
                    'semester' => 'Periode untuk tahun ajaran dan semester tersebut sudah tersedia.'
                ])
                ->withInput();
        }

        $dataPeriode->update($validated);

        return redirect()
            ->route('admin.periode-akademik')
            ->with('success', 'Periode akademik berhasil diperbarui.');
    }

    public function activate($periode)
    {
        $dataPeriode = PeriodeAkademik::findOrFail($periode);

        DB::transaction(function () use ($dataPeriode) {
            PeriodeAkademik::query()->update([
                'status_periode' => 'Tidak Aktif',
            ]);

            $dataPeriode->update([
                'status_periode' => 'Aktif',
            ]);
        });

        return redirect()
            ->route('admin.periode-akademik')
            ->with('success', 'Periode akademik berhasil diaktifkan.');
    }

    public function destroy($periode)
    {
        $dataPeriode = PeriodeAkademik::findOrFail($periode);

        if ($dataPeriode->status_periode === 'Aktif') {
            return redirect()
                ->route('admin.periode-akademik')
                ->with('error', 'Periode yang sedang aktif tidak dapat dihapus.');
        }

        if ($dataPeriode->jurnalKelas()->exists()) {
            return redirect()
                ->route('admin.periode-akademik')
                ->with('error', 'Periode tidak dapat dihapus karena sudah digunakan pada jurnal kelas.');
        }

        $digunakanJadwal = DB::table('jadwal_pelajaran')
            ->where('id_periode', $dataPeriode->id_periode)
            ->exists();

        if ($digunakanJadwal) {
            return redirect()
                ->route('admin.periode-akademik')
                ->with('error', 'Periode tidak dapat dihapus karena sudah digunakan pada jadwal pelajaran.');
        }

        $dataPeriode->delete();

        return redirect()
            ->route('admin.periode-akademik')
            ->with('success', 'Periode akademik berhasil dihapus.');
    }
}