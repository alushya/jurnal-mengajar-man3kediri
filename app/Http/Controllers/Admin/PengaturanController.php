<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class PengaturanController extends Controller
{
    private const TAB = ['profil', 'keamanan', 'sekolah', 'sistem'];

    private const PESAN = [
        'required' => ':attribute wajib diisi.',
        'unique' => ':attribute sudah digunakan akun lain.',
        'max.string' => ':attribute maksimal :max karakter.',
        'min.string' => ':attribute minimal :min karakter.',
        'confirmed' => 'Konfirmasi :attribute tidak cocok.',
        'current_password' => 'Kata sandi saat ini salah.',
        'different' => ':attribute harus berbeda dari kata sandi saat ini.',
        'regex' => 'Format :attribute tidak valid.',
    ];

    public function index(Request $request)
    {
        $tab = $request->query('tab', 'profil');

        return view('admin.pengaturan', [
            'tab' => in_array($tab, self::TAB, true) ? $tab : 'profil',
            'user' => $request->user(),
        ]);
    }

    public function updateProfil(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'nama_pengguna' => ['required', 'string', 'max:100'],
            'username' => [
                'required', 'string', 'max:50', 'regex:/^[A-Za-z0-9._-]+$/',
                Rule::unique('pengguna', 'username')->ignore($user->id_pengguna, 'id_pengguna'),
            ],
        ], self::PESAN, [
            'nama_pengguna' => 'Nama lengkap',
            'username' => 'Username',
        ]);

        // forceFill: hanya berisi kolom yang sudah divalidasi (role tidak ikut).
        $user->forceFill($data)->save();

        return $this->kembali('profil', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'password_lama' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', 'different:password_lama', Password::min(8)],
        ], self::PESAN, [
            'password_lama' => 'Kata sandi saat ini',
            'password' => 'Kata sandi baru',
        ]);

        $request->user()->forceFill(['password' => Hash::make($data['password'])])->save();
        $request->session()->regenerate();

        return $this->kembali('keamanan', 'Kata sandi berhasil diubah.');
    }

    private function kembali(string $tab, string $pesan)
    {
        return redirect()->route('admin.pengaturan', ['tab' => $tab])->with('sukses', $pesan);
    }
}
