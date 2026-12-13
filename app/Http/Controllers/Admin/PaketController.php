<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitas;
use App\Models\Paket;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PaketController extends Controller
{
    public function index()
    {
        return view('admin.paket.index', ['paketList' => Paket::orderBy('urutan')->get()]);
    }

    public function create()
    {
        return view('admin.paket.form', ['paket' => new Paket(['tipe' => 'bulanan', 'is_active' => true, 'urutan' => Paket::max('urutan') + 1])]);
    }

    public function store(Request $request)
    {
        $paket = Paket::create($this->validasi($request));
        LogAktivitas::catat('tambah_paket', "Tambah paket {$paket->nama}");

        return redirect()->route('admin.paket.index')->with('success', 'Paket berhasil ditambahkan.');
    }

    public function edit(Paket $paket)
    {
        return view('admin.paket.form', compact('paket'));
    }

    public function update(Request $request, Paket $paket)
    {
        $paket->update($this->validasi($request, $paket));
        LogAktivitas::catat('ubah_paket', "Ubah paket {$paket->nama} (harga {$paket->harga})");

        return redirect()->route('admin.paket.index')->with('success', 'Paket berhasil diperbarui.');
    }

    public function destroy(Paket $paket)
    {
        if ($paket->pendaftar()->exists()) {
            return back()->with('error', 'Paket sudah dipakai pendaftar. Nonaktifkan saja, jangan dihapus.');
        }

        $nama = $paket->nama;
        $paket->delete();
        LogAktivitas::catat('hapus_paket', "Hapus paket {$nama}");

        return back()->with('success', "Paket {$nama} dihapus.");
    }

    private function validasi(Request $request, ?Paket $paket = null): array
    {
        $data = $request->validate([
            'kode'      => ['required', 'alpha_dash', 'max:30', 'unique:paket,kode' . ($paket ? ',' . $paket->id : '')],
            'nama'      => ['required', 'string', 'max:80'],
            'tipe'      => ['required', Rule::in(['bulanan', 'registrasi'])],
            'deskripsi' => ['nullable', 'string', 'max:255'],
            'frekuensi' => ['nullable', 'string', 'max:40'],
            'harga'     => ['required', 'integer', 'min:0'],
            'urutan'    => ['nullable', 'integer', 'min:0'],
        ], [
            'required' => ':attribute wajib diisi.',
            'unique'   => 'Kode paket sudah dipakai.',
            'integer'  => ':attribute harus berupa angka.',
            'min'      => ':attribute tidak boleh negatif.',
        ], ['kode' => 'Kode', 'nama' => 'Nama paket', 'harga' => 'Harga']);

        $data['kode'] = strtoupper($data['kode']);
        $data['urutan'] = $data['urutan'] ?? 1;
        $data['is_unggulan'] = $request->boolean('is_unggulan');
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
