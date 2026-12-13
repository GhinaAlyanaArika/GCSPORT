<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Paket;
use App\Models\Pelatih;
use App\Models\Program;

class PublicController extends Controller
{
    public function home()
    {
        return view('public.home', [
            'programs' => Program::urut()->get(),
            'paketList' => Paket::aktif()->bulanan()->get(),
            'jadwalList' => Jadwal::aktif()->get(),
            'pelatih' => Pelatih::aktif()->first(),
        ]);
    }

    public function about()
    {
        return view('public.about', [
            'pelatih' => Pelatih::aktif()->first(),
        ]);
    }

    public function freeTrial()
    {
        return view('public.free-trial', [
            'program' => Program::aktif()->urut()->first(),
        ]);
    }

    public function memberships()
    {
        return view('public.memberships', [
            'paketList' => Paket::aktif()->bulanan()->get(),
            'registrasi' => Paket::where('kode', 'REGISTRASI')->first(),
        ]);
    }
}
