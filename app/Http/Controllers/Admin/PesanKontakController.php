<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\Gcs;
use App\Http\Controllers\Controller;
use App\Models\PesanKontak;

class PesanKontakController extends Controller
{
    public function index()
    {
        return view('admin.pesan.index', ['pesanList' => PesanKontak::latest()->get()]);
    }

    public function show(PesanKontak $pesan)
    {
        $pesan->update(['sudah_dibaca' => true]);

        $waLink = Gcs::waLink($pesan->whatsapp, "Halo {$pesan->nama}, kami dari Golden Combat Sports menanggapi pesan Anda: \"{$pesan->subjek}\".");

        return view('admin.pesan.show', compact('pesan', 'waLink'));
    }

    public function destroy(PesanKontak $pesan)
    {
        $pesan->delete();

        return redirect()->route('admin.pesan.index')->with('success', 'Pesan dihapus.');
    }
}
