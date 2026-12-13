<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\Gcs;
use App\Http\Controllers\Controller;
use App\Models\LogAktivitas;
use App\Models\Pelatih;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PelatihController extends Controller
{
    public function index()
    {
        return view('admin.pelatih.index', ['pelatihList' => Pelatih::orderBy('urutan')->get()]);
    }

    public function create()
    {
        return view('admin.pelatih.form', ['pelatih' => new Pelatih(['is_active' => true, 'urutan' => Pelatih::max('urutan') + 1])]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);
        $data = $this->simpanFoto($request, $data);

        $pelatih = Pelatih::create($data);
        LogAktivitas::catat('tambah_pelatih', "Tambah profil pelatih {$pelatih->nama}");

        return redirect()->route('admin.pelatih.index')->with('success', 'Profil pelatih berhasil ditambahkan.');
    }

    public function edit(Pelatih $pelatih)
    {
        return view('admin.pelatih.form', compact('pelatih'));
    }

    public function update(Request $request, Pelatih $pelatih)
    {
        $data = $this->validasi($request, $pelatih);
        $data = $this->simpanFoto($request, $data, $pelatih);

        $pelatih->update($data);
        LogAktivitas::catat('ubah_pelatih', "Ubah profil pelatih {$pelatih->nama}");

        return redirect()->route('admin.pelatih.index')->with('success', 'Profil pelatih berhasil diperbarui.');
    }

    public function destroy(Pelatih $pelatih)
    {
        Gcs::hapusFile($pelatih->foto);
        Gcs::hapusFile($pelatih->foto_2);
        $nama = $pelatih->nama;
        $pelatih->delete();
        LogAktivitas::catat('hapus_pelatih', "Hapus profil pelatih {$nama}");

        return back()->with('success', "Profil {$nama} dihapus.");
    }

    private function validasi(Request $request, ?Pelatih $pelatih = null): array
    {
        $data = $request->validate([
            'nama'           => ['required', 'string', 'max:100'],
            'slug'           => ['nullable', 'alpha_dash', 'max:120', 'unique:pelatih,slug' . ($pelatih ? ',' . $pelatih->id : '')],
            'julukan'        => ['nullable', 'string', 'max:60'],
            'jabatan'        => ['nullable', 'string', 'max:150'],
            'perguruan'      => ['nullable', 'string', 'max:100'],
            'ringkasan'      => ['nullable', 'string', 'max:500'],
            'profil'         => ['nullable', 'string', 'max:6000'],
            'perjalanan'     => ['nullable', 'string', 'max:2000'],
            'pencapaian'     => ['nullable', 'string', 'max:2000'],
            'sekolah_binaan' => ['nullable', 'string', 'max:1000'],
            'foto'           => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'foto_2'         => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'urutan'         => ['nullable', 'integer', 'min:1'],
        ], [
            'required' => ':attribute wajib diisi.',
            'max'      => ':attribute terlalu panjang.',
            'unique'   => 'Slug sudah dipakai.',
            'image'    => 'File harus berupa gambar.',
            'mimes'    => 'Foto harus JPG, PNG, atau WEBP.',
        ], ['nama' => 'Nama pelatih']);

        $data['slug'] = $data['slug'] ?: Str::slug($data['nama']);
        $data['urutan'] = $data['urutan'] ?? 1;
        $data['is_active'] = $request->boolean('is_active');
        unset($data['foto'], $data['foto_2']);

        return $data;
    }

    private function simpanFoto(Request $request, array $data, ?Pelatih $pelatih = null): array
    {
        foreach (['foto', 'foto_2'] as $kolom) {
            if ($request->hasFile($kolom)) {
                if ($pelatih) {
                    Gcs::hapusFile($pelatih->{$kolom});
                }
                $data[$kolom] = Gcs::simpanFile($request->file($kolom), 'pelatih', 'pelatih');
            }
        }

        return $data;
    }
}
