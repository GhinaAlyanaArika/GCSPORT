<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** User management (Pertemuan 7) — hanya role admin. */
class UserController extends Controller
{
    public function index()
    {
        return view('admin.pengguna.index', ['users' => User::orderBy('role')->orderBy('name')->get()]);
    }

    public function create()
    {
        return view('admin.pengguna.form', ['user' => new User(['role' => 'karyawan', 'is_active' => true])]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:100'],
            'email'    => ['required', 'email', 'max:120', 'unique:users,email'],
            'phone'    => ['nullable', 'string', 'max:20'],
            'role'     => ['required', Rule::in(['admin', 'karyawan'])],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], $this->pesan());

        $data['is_active'] = $request->boolean('is_active');
        $user = User::create($data);
        LogAktivitas::catat('tambah_user', "Tambah pengguna {$user->email} ({$user->role})");

        return redirect()->route('admin.pengguna.index')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        return view('admin.pengguna.form', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:100'],
            'email'    => ['required', 'email', 'max:120', 'unique:users,email,' . $user->id],
            'phone'    => ['nullable', 'string', 'max:20'],
            'role'     => ['required', Rule::in(['admin', 'karyawan'])],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ], $this->pesan());

        if (empty($data['password'])) {
            unset($data['password']);
        }

        // Admin tidak boleh menurunkan atau menonaktifkan dirinya sendiri
        if ($user->id === auth()->id()) {
            $data['role'] = $user->role;
            $data['is_active'] = true;
        } else {
            $data['is_active'] = $request->boolean('is_active');
        }

        $user->update($data);
        LogAktivitas::catat('ubah_user', "Ubah pengguna {$user->email}");

        return redirect()->route('admin.pengguna.index')->with('success', 'Pengguna berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        $email = $user->email;
        $user->delete();
        LogAktivitas::catat('hapus_user', "Hapus pengguna {$email}");

        return back()->with('success', 'Pengguna dihapus.');
    }

    private function pesan(): array
    {
        return [
            'required'  => ':attribute wajib diisi.',
            'email'     => 'Format email tidak valid.',
            'unique'    => 'Email sudah terdaftar.',
            'min'       => 'Password minimal :min karakter.',
            'confirmed' => 'Konfirmasi password tidak sama.',
        ];
    }
}
