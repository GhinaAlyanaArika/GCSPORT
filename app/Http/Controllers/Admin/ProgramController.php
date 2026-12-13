<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\Gcs;
use App\Http\Controllers\Controller;
use App\Models\LogAktivitas;
use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProgramController extends Controller
{
    public function index()
    {
        return view('admin.program.index', ['programs' => Program::urut()->withCount('pendaftar')->get()]);
    }

    public function create()
    {
        return view('admin.program.form', ['program' => new Program(['status' => 'segera_hadir', 'urutan' => Program::max('urutan') + 1])]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        if ($request->hasFile('foto')) {
            $data['foto'] = Gcs::simpanFile($request->file('foto'), 'program', 'program');
        }

        $program = Program::create($data);
        LogAktivitas::catat('tambah_program', "Tambah program {$program->nama}");

        return redirect()->route('admin.program.index')->with('success', 'Program berhasil ditambahkan.');
    }

    public function edit(Program $program)
    {
        return view('admin.program.form', compact('program'));
    }

    public function update(Request $request, Program $program)
    {
        $data = $this->validasi($request, $program);
        $statusLama = $program->status;

        if ($request->boolean('hapus_foto')) {
            Gcs::hapusFile($program->foto);
            $data['foto'] = null;
        }

        if ($request->hasFile('foto')) {
            Gcs::hapusFile($program->foto);
            $data['foto'] = Gcs::simpanFile($request->file('foto'), 'program', 'program');
        }

        $program->update($data);

        $info = $statusLama !== $program->status ? " (status: {$statusLama} → {$program->status})" : '';
        LogAktivitas::catat('ubah_program', "Ubah program {$program->nama}{$info}");

        return redirect()->route('admin.program.index')->with('success', 'Program berhasil diperbarui.');
    }

    /** Tombol cepat Segera Hadir ⇄ Aktif. */
    public function toggle(Program $program)
    {
        $program->update(['status' => $program->isAktif() ? 'segera_hadir' : 'aktif']);
        LogAktivitas::catat('toggle_program', "Status program {$program->nama} menjadi {$program->status}");

        $label = $program->isAktif() ? 'Aktif' : 'Segera Hadir';

        return back()->with('success', "Program {$program->nama} sekarang berstatus {$label}.");
    }

    public function destroy(Program $program)
    {
        Gcs::hapusFile($program->foto);
        $nama = $program->nama;
        $program->delete();
        LogAktivitas::catat('hapus_program', "Hapus program {$nama}");

        return back()->with('success', "Program {$nama} dihapus.");
    }

    private function validasi(Request $request, ?Program $program = null): array
    {
        $data = $request->validate([
            'nama'              => ['required', 'string', 'max:60'],
            'slug'              => ['nullable', 'alpha_dash', 'max:80', 'unique:program,slug' . ($program ? ',' . $program->id : '')],
            'asal'              => ['nullable', 'string', 'max:60'],
            'usia'              => ['nullable', 'string', 'max:40'],
            'deskripsi_singkat' => ['nullable', 'string', 'max:200'],
            'deskripsi'         => ['nullable', 'string', 'max:5000'],
            'manfaat'           => ['nullable', 'string', 'max:2000'],
            'foto'              => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'status'            => ['required', 'in:aktif,segera_hadir'],
            'urutan'            => ['nullable', 'integer', 'min:1'],
        ], [
            'required'   => ':attribute wajib diisi.',
            'max'        => ':attribute terlalu panjang.',
            'unique'     => 'Slug sudah dipakai program lain.',
            'image'      => 'File harus berupa gambar.',
            'mimes'      => 'Foto harus JPG, PNG, atau WEBP.',
            'foto.max'   => 'Ukuran foto maksimal 5 MB.',
        ], [
            'nama' => 'Nama program', 'status' => 'Status',
        ]);

        $data['slug'] = $data['slug'] ?: Str::slug($data['nama']);
        $data['urutan'] = $data['urutan'] ?? 1;
        unset($data['foto']);

        return $data;
    }
}
