<?php

namespace App\Http\Controllers;

use App\Helpers\CodeGenerator;
use App\Helpers\Gcs;
use App\Models\Invoice;
use App\Models\LogAktivitas;
use App\Models\Paket;
use App\Models\Pendaftar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;

class CekStatusController extends Controller
{
    public function index(Request $request)
    {
        $modeCari = $request->query('mode', 'kode') === 'lupa' ? 'lupa' : 'kode';
        $q = trim((string) $request->query('q', ''));
        $waLast4 = preg_replace('/\D+/', '', (string) $request->query('wa_last4', ''));
        $waFull = preg_replace('/\D+/', '', (string) $request->query('wa_full', ''));
        $tglLahir = trim((string) $request->query('tanggal_lahir', ''));
        $namaAnak = trim((string) $request->query('nama_anak', ''));

        $hasil = collect();
        $recovered = collect();
        $mode = null; // 'verified' | 'need_fields'
        $rateLimited = false;
        $submitted = ($modeCari === 'kode' && ($q !== '' || $waLast4 !== '' || $tglLahir !== ''))
            || ($modeCari === 'lupa' && ($waFull !== '' || $tglLahir !== '' || $namaAnak !== ''));

        if ($submitted) {
            $ipKey = 'cek-status-fail:' . $request->ip();
            if (RateLimiter::tooManyAttempts($ipKey, 5)) {
                $rateLimited = true;
            } else {
                if ($modeCari === 'lupa') {
                    if (strlen($waFull) < 9 || $tglLahir === '' || mb_strlen($namaAnak) < 2) {
                        $mode = 'need_fields';
                    } else {
                        $nomor = [$waFull, Gcs::nomorWa($waFull)];
                        if (str_starts_with($waFull, '62')) {
                            $nomor[] = '0' . substr($waFull, 2);
                        }
                        $needleName = mb_strtolower(preg_replace('/\s+/', ' ', $namaAnak));
                        $candidates = Pendaftar::whereIn('whatsapp', $nomor)
                            ->whereDate('tanggal_lahir', $tglLahir)
                            ->latest()
                            ->get();
                        $recovered = $candidates->filter(function ($p) use ($needleName) {
                            $stored = mb_strtolower(preg_replace('/\s+/', ' ', trim((string) $p->nama_lengkap)));
                            return $stored === $needleName;
                        })->values();
                        if ($recovered->isEmpty()) {
                            RateLimiter::hit($ipKey, 600);
                        }
                        $mode = 'verified';
                    }
                } else {
                    $upperQ = strtoupper($q);
                    if ($upperQ === '' || $tglLahir === '' || strlen($waLast4) !== 4) {
                        $mode = 'need_fields';
                    } else {
                        $found = Pendaftar::with(['program', 'paket', 'invoice', 'pembayaran'])
                            ->where('no_registrasi', $upperQ)
                            ->whereDate('tanggal_lahir', $tglLahir)
                            ->get();
                        $hasil = $found->filter(function ($p) use ($waLast4) {
                            $digits = preg_replace('/\D+/', '', (string) $p->whatsapp);
                            return str_ends_with($digits, $waLast4);
                        })->values();
                        if ($hasil->isEmpty()) {
                            RateLimiter::hit($ipKey, 600);
                        }
                        $mode = 'verified';
                    }
                }
            }
        }

        $paketBulanan = Paket::where('tipe', 'bulanan')->where('is_active', true)->orderBy('urutan')->get();

        return view('public.cek-status', [
            'modeCari'      => $modeCari,
            'q'             => $q,
            'wa_last4'      => $waLast4,
            'wa_full'       => $waFull,
            'tanggal_lahir' => $tglLahir,
            'nama_anak'     => $namaAnak,
            'hasil'         => $hasil,
            'recovered'     => $recovered,
            'mode'          => $mode,
            'submitted'     => $submitted,
            'rateLimited'   => $rateLimited,
            'paketBulanan'  => $paketBulanan,
        ]);
    }

    public function perpanjang(Request $request)
    {
        $data = $request->validate([
            'token'        => ['required', 'string', 'exists:pendaftar,token'],
            'paket_id'     => ['required', 'integer', 'exists:paket,id'],
            'durasi_bulan' => ['required', 'integer', Rule::in([1, 3, 6, 12])],
        ]);

        $pendaftar = Pendaftar::where('token', $data['token'])->firstOrFail();
        abort_if($pendaftar->is_trial, 403, 'Peserta Coba Gratis silakan daftar sebagai anggota penuh.');

        $paket = Paket::findOrFail($data['paket_id']);
        $durasi = (int) $data['durasi_bulan'];
        $total = $paket->harga * $durasi;

        do {
            $noInvoice = CodeGenerator::generate('INV');
        } while (Invoice::where('no_invoice', $noInvoice)->exists());

        Invoice::create([
            'no_invoice'     => $noInvoice,
            'pendaftar_id'   => $pendaftar->id,
            'items'          => [[
                'nama'   => "Perpanjangan {$paket->nama} ({$durasi} Bulan)",
                'jumlah' => $total,
            ]],
            'subtotal'       => $total,
            'diskon'         => 0,
            'total'          => $total,
            'status'         => 'Belum Dibayar',
            'diterbitkan_at' => now(),
        ]);

        $pendaftar->update(['paket_id' => $paket->id]);

        LogAktivitas::catat(
            'perpanjangan_paket',
            "Orang tua {$pendaftar->nama_ortu} membuat tagihan perpanjangan {$durasi} bulan ({$noInvoice})",
            $pendaftar->id
        );

        return redirect()->route('pembayaran.show', $pendaftar->token)
            ->with('success', "Tagihan perpanjangan {$durasi} bulan ({$noInvoice}) berhasil dibuat. Silakan lanjutkan pembayaran.");
    }
}
