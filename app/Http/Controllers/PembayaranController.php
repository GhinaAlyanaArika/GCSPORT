<?php

namespace App\Http\Controllers;

use App\Models\LogAktivitas;
use App\Models\Pembayaran;
use App\Models\Pendaftar;
use App\Models\PengaturanPembayaran;
use App\Helpers\CodeGenerator;
use App\Helpers\Gcs;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PembayaranController extends Controller
{
    public function show(Pendaftar $pendaftar)
    {
        abort_if($pendaftar->is_trial, 404);

        $pendaftar->load(['program', 'paket', 'invoice', 'pembayaran']);

        return view('public.pembayaran', [
            'pendaftar' => $pendaftar,
            'invoice' => $pendaftar->invoice->sortByDesc('id')->first(),
            'pengaturan' => PengaturanPembayaran::saatIni(),
        ]);
    }

    public function store(Request $request, Pendaftar $pendaftar)
    {
        abort_if($pendaftar->is_trial, 404);

        $invoice = $pendaftar->invoice()->latest('id')->firstOrFail();

        if ($invoice->status === 'Lunas') {
            return back()->with('error', 'Invoice ini sudah lunas.');
        }

        if ($pendaftar->pembayaran()->where('status', 'Menunggu Konfirmasi')->exists()) {
            return back()->with('error', 'Pembayaran Anda sedang menunggu konfirmasi admin.');
        }

        $data = $request->validate([
            'metode' => ['required', Rule::in(['transfer', 'tunai'])],
            'bukti'  => ['required_if:metode,transfer', 'nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ], [
            'metode.required'     => 'Pilih metode pembayaran.',
            'bukti.required_if'   => 'Unggah bukti transfer.',
            'bukti.mimes'         => 'Bukti harus berupa JPG, PNG, atau PDF.',
            'bukti.max'           => 'Ukuran bukti maksimal 5 MB.',
        ]);

        $path = null;
        $namaAsli = null;
        if ($data['metode'] === 'transfer' && $request->hasFile('bukti')) {
            $namaAsli = $request->file('bukti')->getClientOriginalName();
            $path = Gcs::simpanFile($request->file('bukti'), 'bukti', 'bukti');
        }

        do {
            $noPembayaran = CodeGenerator::generate('PYM');
        } while (Pembayaran::where('no_pembayaran', $noPembayaran)->exists());

        $pembayaran = Pembayaran::create([
            'no_pembayaran'   => $noPembayaran,
            'pendaftar_id'    => $pendaftar->id,
            'invoice_id'      => $invoice->id,
            'jenis'           => 'Registrasi + Iuran Bulan Pertama',
            'metode'          => $data['metode'],
            'jumlah'          => $invoice->total,
            'status'          => 'Menunggu Konfirmasi',
            'bukti'           => $path,
            'nama_file_bukti' => $namaAsli,
            'tanggal_bayar'   => now()->toDateString(),
        ]);

        $pendaftar->update(['status' => 'Perlu Verifikasi']);

        LogAktivitas::catat(
            'pembayaran_masuk',
            "Orang tua {$pendaftar->nama_ortu} mengirim pembayaran {$data['metode']} {$pembayaran->no_pembayaran}",
            $pendaftar->id
        );

        $pesan = $data['metode'] === 'transfer'
            ? 'Bukti transfer berhasil dikirim. Admin akan memverifikasi pembayaran Anda.'
            : 'Pilihan bayar tunai tercatat. Silakan bayar di lokasi latihan, admin akan mengonfirmasi.';

        return redirect()->route('pembayaran.show', $pendaftar->token)->with('success', $pesan);
    }
}
