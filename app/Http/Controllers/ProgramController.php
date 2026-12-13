<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Paket;
use App\Models\Program;

class ProgramController extends Controller
{
    /** Halaman /program: 4 kotak kecil + detail program pertama. */
    public function index()
    {
        $programs = Program::urut()->get();
        $terpilih = $programs->firstWhere('status', 'aktif') ?? $programs->first();

        return $this->tampil($programs, $terpilih);
    }

    /** Halaman /program/{slug}: kotak yang diklik menjadi program terpilih. */
    public function show(Program $program)
    {
        return $this->tampil(Program::urut()->get(), $program);
    }

    private function tampil($programs, ?Program $terpilih)
    {
        return view('public.program', [
            'programs' => $programs,
            'terpilih' => $terpilih,
            'jadwalList' => Jadwal::aktif()->get(),
            'paketList' => Paket::aktif()->bulanan()->get(),
            'registrasi' => Paket::where('kode', 'REGISTRASI')->first(),
        ]);
    }
}
