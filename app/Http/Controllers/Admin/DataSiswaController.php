<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DataSiswaController extends Controller
{
    public function index()
    {
        $kelasOptions = Kelas::orderBy('nama_kelas')->get();

        $siswaList = Siswa::with('kelas')
            ->orderBy('id_kelas')
            ->orderBy('nomor_absen')
            ->get()
            ->map(function (Siswa $siswa) {
                return [
                    'id' => $siswa->id_siswa,
                    'id_kelas' => $siswa->id_kelas,
                    'nisn' => $siswa->NIS,
                    'nama' => $siswa->nama_siswa,
                    'jk' => $siswa->jenis_kelamin === 'L'
                        ? 'Laki-laki'
                        : 'Perempuan',
                    'jk_code' => $siswa->jenis_kelamin,
                    'kelas' => $siswa->kelas?->nama_kelas ?? '-',
                    'nomor_absen' => $siswa->nomor_absen,
                    'telepon' => '-',
                    'status' => $siswa->status_siswa ?? 'Aktif',
                ];
            });

        return view(
            'admin.data-siswa',
            compact('siswaList', 'kelasOptions')
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'NIS' => [
                'required',
                'string',
                'max:30',
                'unique:siswa,NIS',
            ],
            'nama_siswa' => [
                'required',
                'string',
                'max:100',
            ],
            'id_kelas' => [
                'required',
                'integer',
                'exists:kelas,id_kelas',
            ],
            'nomor_absen' => [
                'required',
                'integer',
                'min:1',
                Rule::unique('siswa', 'nomor_absen')
                    ->where('id_kelas', $request->id_kelas),
            ],
            'jenis_kelamin' => [
                'required',
                Rule::in(['L', 'P']),
            ],
            'status_siswa' => [
                'required',
                Rule::in(['Aktif', 'Tidak Aktif']),
            ],
        ], [
            'NIS.unique' => 'NISN sudah terdaftar.',
            'nomor_absen.unique' =>
                'Nomor absen tersebut sudah digunakan di kelas ini.',
        ]);

        Siswa::create($validated);

        return redirect()
            ->route('admin.data-siswa')
            ->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function update(Request $request, Siswa $siswa)
    {
        $validated = $request->validate([
            'NIS' => [
                'required',
                'string',
                'max:30',
                Rule::unique('siswa', 'NIS')
                    ->ignore($siswa->id_siswa, 'id_siswa'),
            ],
            'nama_siswa' => [
                'required',
                'string',
                'max:100',
            ],
            'id_kelas' => [
                'required',
                'integer',
                'exists:kelas,id_kelas',
            ],
            'nomor_absen' => [
                'required',
                'integer',
                'min:1',
                Rule::unique('siswa', 'nomor_absen')
                    ->where('id_kelas', $request->id_kelas)
                    ->ignore($siswa->id_siswa, 'id_siswa'),
            ],
            'jenis_kelamin' => [
                'required',
                Rule::in(['L', 'P']),
            ],
            'status_siswa' => [
                'required',
                Rule::in(['Aktif', 'Tidak Aktif']),
            ],
        ], [
            'NIS.unique' => 'NISN sudah terdaftar.',
            'nomor_absen.unique' =>
                'Nomor absen tersebut sudah digunakan di kelas ini.',
        ]);

        $siswa->update($validated);

        return redirect()
            ->route('admin.data-siswa')
            ->with('success', 'Data siswa berhasil diperbarui.');
    }
}