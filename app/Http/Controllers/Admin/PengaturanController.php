<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitas;
use App\Models\PengaturanPembayaran;
use Illuminate\Http\Request;

class PengaturanController extends Controller
{
    public function edit()
    {
        return view('admin.pengaturan.pembayaran', ['pengaturan' => PengaturanPembayaran::saatIni()]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'nama_bank'       => ['nullable', 'string', 'max:60'],
            'no_rekening'     => ['nullable', 'string', 'max:40'],
            'atas_nama'       => ['nullable', 'string', 'max:100'],
            'instruksi_tunai' => ['nullable', 'string', 'max:1000'],
            'lokasi_tunai'    => ['nullable', 'string', 'max:200'],
            'whatsapp_admin'  => ['nullable', 'regex:/^[0-9]{10,15}$/'],
        ], ['whatsapp_admin.regex' => 'Nomor WhatsApp hanya angka 10–15 digit.']);

        $data['transfer_aktif'] = $request->boolean('transfer_aktif');
        $data['tunai_aktif'] = $request->boolean('tunai_aktif');

        PengaturanPembayaran::saatIni()->update($data);
        LogAktivitas::catat('ubah_pengaturan', 'Ubah pengaturan pembayaran');

        return back()->with('success', 'Pengaturan pembayaran disimpan.');
    }
}
