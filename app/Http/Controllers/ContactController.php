<?php

namespace App\Http\Controllers;

use App\Helpers\Gcs;
use App\Models\PesanKontak;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        return view('public.contact');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama'     => ['required', 'string', 'max:120'],
            'email'    => ['required', 'email', 'max:120'],
            'whatsapp' => ['required', 'regex:/^[0-9+\s-]{9,20}$/'],
            'subjek'   => ['required', 'string', 'max:150'],
            'pesan'    => ['required', 'string', 'max:2000'],
        ], [
            'required'       => ':attribute wajib diisi.',
            'email'          => 'Format email tidak valid.',
            'whatsapp.regex' => 'Nomor WhatsApp tidak valid.',
            'max'            => ':attribute terlalu panjang.',
        ], [
            'nama' => 'Nama', 'email' => 'Email', 'whatsapp' => 'Nomor WhatsApp',
            'subjek' => 'Subjek', 'pesan' => 'Isi pesan',
        ]);

        PesanKontak::create($data);

        $teks = "Halo Golden Combat Sports, saya {$data['nama']}.\n"
            . "Subjek: {$data['subjek']}\n\n{$data['pesan']}\n\n"
            . "Kontak saya: {$data['whatsapp']} / {$data['email']}";

        return redirect()->route('contact.sent')->with('wa_link', Gcs::waLink(null, $teks));
    }

    public function sent()
    {
        if (! session('wa_link')) {
            return redirect()->route('contact');
        }

        return view('public.contact-sent', ['waLink' => session('wa_link')]);
    }
}
