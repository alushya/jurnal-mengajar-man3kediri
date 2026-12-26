<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MataPelajaran;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DataMataPelajaranController extends Controller
{
    public function index()
    {
        $mapelList = MataPelajaran::orderBy('nama_mapel')
            ->get()
            ->map(function ($mapel) {
                return [
                    'id' => $mapel->id_mapel,
                    'kode' => $mapel->kode_mapel,
                    'nama' => $mapel->nama_mapel,
                    'tingkat' => $mapel->tingkat,
                    'status' => $mapel->status_mapel,
                ];
            });

        return view('admin.mata-pelajaran', compact('mapelList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_mapel' => [
                'required',
                'string',
                'max:20',
                'unique:mata_pelajaran,kode_mapel',
            ],
            'nama_mapel' => [
                'required',
                'string',
                'max:100',
                'unique:mata_pelajaran,nama_mapel',
            ],
            'tingkat' => ['required', 'string', 'max:50'],
            'status_mapel' => [
                'required',
                Rule::in(['Aktif', 'Tidak Aktif']),
            ],
        ], [
            'kode_mapel.unique' => 'Kode mata pelajaran sudah digunakan.',
            'nama_mapel.unique' => 'Nama mata pelajaran sudah digunakan.',
        ]);

        MataPelajaran::create($validated);

        return redirect()
            ->route('admin.mata-pelajaran')
            ->with('success', 'Mata pelajaran berhasil ditambahkan.');
    }

    public function update(Request $request, $mapel)
    {
        $mataPelajaran = MataPelajaran::findOrFail($mapel);

        $validated = $request->validate([
            'kode_mapel' => [
                'required',
                'string',
                'max:20',
                Rule::unique('mata_pelajaran', 'kode_mapel')
                    ->ignore($mataPelajaran->id_mapel, 'id_mapel'),
            ],
            'nama_mapel' => [
                'required',
                'string',
                'max:100',
                Rule::unique('mata_pelajaran', 'nama_mapel')
                    ->ignore($mataPelajaran->id_mapel, 'id_mapel'),
            ],
            'tingkat' => ['required', 'string', 'max:50'],
            'status_mapel' => [
                'required',
                Rule::in(['Aktif', 'Tidak Aktif']),
            ],
        ], [
            'kode_mapel.unique' => 'Kode mata pelajaran sudah digunakan.',
            'nama_mapel.unique' => 'Nama mata pelajaran sudah digunakan.',
        ]);

        $mataPelajaran->update($validated);

        return redirect()
            ->route('admin.mata-pelajaran')
            ->with('success', 'Mata pelajaran berhasil diperbarui.');
    }
}
