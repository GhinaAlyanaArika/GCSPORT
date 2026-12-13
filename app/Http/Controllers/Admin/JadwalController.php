<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    public const HARI = ['Minggu' => 0, 'Senin' => 1, 'Selasa' => 2, 'Rabu' => 3, 'Kamis' => 4, 'Jumat' => 5, 'Sabtu' => 6];

    public function index()
    {
        return view('admin.jadwal.index', ['jadwalList' => Jadwal::orderBy('urutan')->get()]);
    }

    public function create()
    {
        return view('admin.jadwal.form', [
            'jadwal' => new Jadwal(['is_active' => true, 'urutan' => Jadwal::max('urutan') + 1]),
            'hariList' => array_keys(self::HARI),
        ]);
    }

    public function store(Request $request)
    {
        $jadwal = Jadwal::create($this->validasi($request));
        LogAktivitas::catat('tambah_jadwal', "Tambah jadwal {$jadwal->hari} {$jadwal->jam_mulai}");

        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function edit(Jadwal $jadwal)
    {
        return view('admin.jadwal.form', ['jadwal' => $jadwal, 'hariList' => array_keys(self::HARI)]);
    }

    public function update(Request $request, Jadwal $jadwal)
    {
        $jadwal->update($this->validasi($request));
        LogAktivitas::catat('ubah_jadwal', "Ubah jadwal {$jadwal->hari} {$jadwal->jam_mulai}");

        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroy(Jadwal $jadwal)
    {
        $jadwal->delete();
        LogAktivitas::catat('hapus_jadwal', "Hapus jadwal {$jadwal->hari} {$jadwal->jam_mulai}");

        return back()->with('success', 'Jadwal dihapus.');
    }

    private function validasi(Request $request): array
    {
        $data = $request->validate([
            'hari'          => ['required', 'in:' . implode(',', array_keys(self::HARI))],
            'jam_mulai'     => ['required', 'date_format:H:i'],
            'jam_selesai'   => ['required', 'date_format:H:i', 'after:jam_mulai'],
            'label'         => ['required', 'string', 'max:120'],
            'kelompok_usia' => ['nullable', 'string', 'max:60'],
            'lokasi'        => ['nullable', 'string', 'max:150'],
            'urutan'        => ['nullable', 'integer', 'min:1'],
        ], [
            'required'    => ':attribute wajib diisi.',
            'date_format' => ':attribute harus berformat JJ:MM.',
            'after'       => 'Jam selesai harus setelah jam mulai.',
        ], ['hari' => 'Hari', 'jam_mulai' => 'Jam mulai', 'jam_selesai' => 'Jam selesai', 'label' => 'Nama sesi']);

        $data['hari_ke'] = self::HARI[$data['hari']];
        $data['urutan'] = $data['urutan'] ?? 1;
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
