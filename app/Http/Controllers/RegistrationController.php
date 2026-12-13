<?php

namespace App\Http\Controllers;

use App\Helpers\CodeGenerator;
use App\Helpers\Gcs;
use App\Http\Requests\StorePendaftaranRequest;
use App\Models\Invoice;
use App\Models\Jadwal;
use App\Models\Paket;
use App\Models\Pendaftar;
use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RegistrationController extends Controller
{
    public function create(Request $request)
    {
        $isTrial = $request->query('type') === 'trial';
        $programs = Program::urut()->get();

        $programDipilih = $programs->firstWhere('slug', $request->query('program'));
        if (! $programDipilih || ! $programDipilih->isAktif()) {
            $programDipilih = $programs->firstWhere('status', 'aktif');
        }

        $paketList = Paket::aktif()->bulanan()->get();
        $paketDipilih = $paketList->firstWhere('kode', $request->query('paket')) ?? $paketList->first();

        return view('public.register', [
            'isTrial' => $isTrial,
            'programs' => $programs,
            'programDipilih' => $programDipilih,
            'paketList' => $paketList,
            'paketDipilih' => $paketDipilih,
            'jadwalList' => Jadwal::aktif()->get(),
            'provinsiList' => Gcs::PROVINSI,
            'registrasi' => Paket::where('kode', 'REGISTRASI')->first(),
        ]);
    }

    public function store(StorePendaftaranRequest $request)
    {
        $data = $request->validated();
        $isTrial = $data['tipe'] === 'free_trial';

        // Aturan mitra: Free Trial hanya boleh didaftarkan satu kali per nomor WhatsApp.
        if ($isTrial && Pendaftar::withTrashed()
            ->where('tipe', 'free_trial')
            ->where('whatsapp', $data['whatsapp'])
            ->exists()) {
            return back()->withInput()->withErrors([
                'whatsapp' => 'Nomor WhatsApp ini sudah pernah dipakai mendaftar Free Trial. Free Trial hanya dapat didaftarkan satu kali.',
            ]);
        }

        $paket = $isTrial ? null : Paket::where('kode', $data['paket'])->firstOrFail();
        $biayaRegistrasi = $isTrial ? null : Paket::where('kode', 'REGISTRASI')->first();

        $pendaftar = DB::transaction(function () use ($data, $isTrial, $paket, $biayaRegistrasi) {
            $prefix = $isTrial ? 'TRL' : 'GCS';
            do {
                $noRegistrasi = CodeGenerator::generate($prefix);
            } while (Pendaftar::withTrashed()->where('no_registrasi', $noRegistrasi)->exists());

            $pendaftar = Pendaftar::create([
                'no_registrasi'     => $noRegistrasi,
                'token'             => Str::random(32),
                'tipe'              => $data['tipe'],
                'nama_lengkap'      => $data['nama_lengkap'],
                'jenis_kelamin'     => $data['jenis_kelamin'],
                'tempat_lahir'      => $data['tempat_lahir'],
                'tanggal_lahir'     => $data['tanggal_lahir'],
                'jalan'             => $data['jalan'],
                'nomor_rumah'       => $data['nomor_rumah'],
                'rt'                => $data['rt'],
                'rw'                => $data['rw'],
                'kelurahan'         => $data['kelurahan'],
                'kecamatan'         => $data['kecamatan'],
                'kota'              => $data['kota'],
                'provinsi'          => $data['provinsi'],
                'kode_pos'          => $data['kode_pos'],
                'riwayat_kesehatan' => $data['riwayat_kesehatan'] ?? null,
                'nama_ortu'         => $data['nama_ortu'],
                'whatsapp'          => $data['whatsapp'],
                'instagram'         => $data['instagram'] ?? null,
                'program_id'        => $data['program_id'],
                'paket_id'          => $paket?->id,
                'jadwal_id'         => $data['jadwal_id'] ?? null,
                'status'            => $isTrial ? 'Menunggu Review' : 'Menunggu Pembayaran',
            ]);

            if (! $isTrial) {
                $items = [];
                if ($biayaRegistrasi) {
                    $items[] = ['nama' => 'Biaya Registrasi Awal', 'jumlah' => $biayaRegistrasi->harga];
                }
                $items[] = ['nama' => 'Iuran Bulan Pertama — ' . $paket->nama, 'jumlah' => $paket->harga];
                $subtotal = array_sum(array_column($items, 'jumlah'));

                do {
                    $noInvoice = CodeGenerator::generate('INV');
                } while (Invoice::where('no_invoice', $noInvoice)->exists());

                Invoice::create([
                    'no_invoice'     => $noInvoice,
                    'pendaftar_id'   => $pendaftar->id,
                    'items'          => $items,
                    'subtotal'       => $subtotal,
                    'diskon'         => 0,
                    'total'          => $subtotal,
                    'status'         => 'Belum Dibayar',
                    'diterbitkan_at' => now(),
                ]);
            }

            return $pendaftar;
        });

        return redirect()->route('register.success', $pendaftar->token);
    }

    public function success(Pendaftar $pendaftar)
    {
        $pendaftar->load(['program', 'paket', 'jadwal', 'invoice']);

        $teks = "Halo admin Golden Combat Sports, saya sudah mendaftar dengan nomor registrasi {$pendaftar->no_registrasi} "
            . "atas nama {$pendaftar->nama_lengkap}. Mohon konfirmasinya.";

        return view('public.register-success', [
            'pendaftar' => $pendaftar,
            'waLink' => Gcs::waLink(null, $teks),
        ]);
    }
}
