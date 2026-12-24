<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class DataGuruController extends Controller
{
    public function index()
    {
        $gurus = Guru::with(['pengguna', 'jadwalPelajaran.mataPelajaran'])
            ->orderBy('nama_guru')
            ->get();

        $guruList = $gurus->map(function (Guru $guru) {
            $pengguna = $guru->pengguna;
            $mapel = $guru->jadwalPelajaran
                ->pluck('mataPelajaran.nama_mapel')
                ->filter()
                ->unique()
                ->values();

            return [
                'id' => $guru->id_guru,
                'nama' => $guru->nama_guru,
                'nip' => $guru->nip,
                'username' => $pengguna?->username ?? '-',
                'mapel' => $mapel->isNotEmpty()
                    ? $mapel->implode(', ')
                    : 'Belum ada jadwal',
                'telepon' => '-',
                'status' => ($pengguna?->status_akun === 'Nonaktif')
                    ? 'Tidak Aktif'
                    : 'Aktif',
            ];
        })->values();

        $mapelOptions = $gurus->flatMap(fn (Guru $guru) => $guru->jadwalPelajaran
            ->map(fn ($jadwal) => $jadwal->mataPelajaran?->nama_mapel))
            ->filter()->unique()->sort()->values();

        return view('admin.data-guru', compact('guruList', 'mapelOptions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'nip' => ['required', 'string', 'max:30', 'unique:guru,nip'],
            'username' => ['required', 'string', 'max:100', 'unique:pengguna,username'],
            'password' => ['required', 'string', 'min:6'],
            'status' => ['required', Rule::in(['Aktif', 'Tidak Aktif'])],
        ]);

        DB::transaction(function () use ($validated) {
            $pengguna = Pengguna::create([
                'username' => $validated['username'],
                'password' => Hash::make($validated['password']),
                'nama_pengguna' => $validated['nama'],
                'role' => 'Guru',
                'status_akun' => $validated['status'] === 'Aktif' ? 'Aktif' : 'Nonaktif',
            ]);

            Guru::create([
                'id_pengguna' => $pengguna->id_pengguna,
                'nip' => $validated['nip'],
                'nama_guru' => $validated['nama'],
            ]);
        });

        return redirect()->route('admin.data-guru')->with('success', 'Data guru berhasil ditambahkan.');
    }

    public function update(Request $request, Guru $guru)
    {
        $pengguna = $guru->pengguna;
        abort_unless($pengguna, 404, 'Akun pengguna guru tidak ditemukan.');

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'nip' => ['required', 'string', 'max:30', Rule::unique('guru', 'nip')->ignore($guru->id_guru, 'id_guru')],
            'username' => ['required', 'string', 'max:100', Rule::unique('pengguna', 'username')->ignore($pengguna->id_pengguna, 'id_pengguna')],
            'password' => ['nullable', 'string', 'min:6'],
            'status' => ['required', Rule::in(['Aktif', 'Tidak Aktif'])],
        ]);

        DB::transaction(function () use ($validated, $guru, $pengguna) {
            $pengguna->username = $validated['username'];
            $pengguna->nama_pengguna = $validated['nama'];
            $pengguna->status_akun = $validated['status'] === 'Aktif' ? 'Aktif' : 'Nonaktif';
            if (!empty($validated['password'])) {
                $pengguna->password = Hash::make($validated['password']);
            }
            $pengguna->save();

            $guru->nama_guru = $validated['nama'];
            $guru->nip = $validated['nip'];
            $guru->save();
        });

        return redirect()->route('admin.data-guru')->with('success', 'Data guru berhasil diperbarui.');
    }
}
