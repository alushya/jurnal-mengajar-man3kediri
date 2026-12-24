<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DataKelasController extends Controller
{
    public function index()
    {
        $kelasList = Kelas::with('waliKelas')
            ->withCount('siswa')
            ->orderBy('tingkat')
            ->orderBy('nama_kelas')
            ->get()
            ->map(function (Kelas $kelas) {
                return [
                    'id' => $kelas->id_kelas,
                    'nama' => $kelas->nama_kelas,
                    'tingkat' => $kelas->tingkat,
                    'id_wali_kelas' => $kelas->id_wali_kelas,
                    'wali' => $kelas->waliKelas?->nama_guru ?? '-',
                    'jumlah' => (int) $kelas->siswa_count,
                    'ruang' => $kelas->ruang_kelas ?? '-',
                    'status' => $kelas->status_kelas ?? 'Aktif',
                ];
            });

        $guruOptions = Guru::orderBy('nama_guru')
            ->get(['id_guru', 'nama_guru']);

        return view('admin.data-kelas', compact('kelasList', 'guruOptions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kelas' => ['required', 'string', 'max:50', 'unique:kelas,nama_kelas'],
            'tingkat' => ['required', Rule::in(['X', 'XI', 'XII'])],
            'id_wali_kelas' => ['nullable', 'integer', 'exists:guru,id_guru'],
            'ruang_kelas' => ['required', 'string', 'max:50'],
            'status_kelas' => ['required', Rule::in(['Aktif', 'Tidak Aktif'])],
        ], [
            'nama_kelas.unique' => 'Nama kelas sudah terdaftar.',
            'id_wali_kelas.exists' => 'Wali kelas yang dipilih tidak ditemukan.',
        ]);

        Kelas::create($validated);

        return redirect()->route('admin.data-kelas')
            ->with('success', 'Data kelas berhasil ditambahkan.');
    }

    public function update(Request $request, Kelas $kelas)
    {
        $validated = $request->validate([
            'nama_kelas' => [
                'required', 'string', 'max:50',
                Rule::unique('kelas', 'nama_kelas')->ignore($kelas->id_kelas, 'id_kelas'),
            ],
            'tingkat' => ['required', Rule::in(['X', 'XI', 'XII'])],
            'id_wali_kelas' => ['nullable', 'integer', 'exists:guru,id_guru'],
            'ruang_kelas' => ['required', 'string', 'max:50'],
            'status_kelas' => ['required', Rule::in(['Aktif', 'Tidak Aktif'])],
        ], [
            'nama_kelas.unique' => 'Nama kelas sudah terdaftar.',
            'id_wali_kelas.exists' => 'Wali kelas yang dipilih tidak ditemukan.',
        ]);

        $kelas->update($validated);

        return redirect()->route('admin.data-kelas')
            ->with('success', 'Data kelas berhasil diperbarui.');
    }
}
