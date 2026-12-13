<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Pendaftar;
use App\Models\PesanKontak;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $statistik = [
            'aktif'           => Pendaftar::where('status', 'Aktif')->count(),
            'menunggu_bayar'  => Pendaftar::where('status', 'Menunggu Pembayaran')->count(),
            'perlu_verifikasi' => Pembayaran::where('status', 'Menunggu Konfirmasi')->count(),
            'total'           => Pendaftar::count(),
            'free_trial'      => Pendaftar::where('tipe', 'free_trial')->count(),
            'pesan_baru'      => PesanKontak::where('sudah_dibaca', false)->count(),
            'pemasukan_bulan' => (int) Pembayaran::where('status', 'Terkonfirmasi')
                ->whereYear('tanggal_bayar', now()->year)
                ->whereMonth('tanggal_bayar', now()->month)
                ->sum('jumlah'),
        ];

        // Grafik pendaftar 6 bulan terakhir
        $grafikLabel = [];
        $grafikData = [];
        for ($i = 5; $i >= 0; $i--) {
            $bulan = Carbon::now()->startOfMonth()->subMonths($i);
            $grafikLabel[] = $bulan->locale('id')->translatedFormat('M Y');
            $grafikData[] = Pendaftar::whereYear('created_at', $bulan->year)
                ->whereMonth('created_at', $bulan->month)->count();
        }

        // Komposisi status
        $perStatus = Pendaftar::selectRaw('status, COUNT(*) as jumlah')
            ->groupBy('status')->pluck('jumlah', 'status');

        return view('admin.dashboard', [
            'statistik'   => $statistik,
            'terbaru'     => Pendaftar::with(['program', 'paket'])->latest()->take(6)->get(),
            'menunggu'    => Pembayaran::with('pendaftar')->where('status', 'Menunggu Konfirmasi')->latest()->take(5)->get(),
            'grafikLabel' => $grafikLabel,
            'grafikData'  => $grafikData,
            'perStatus'   => $perStatus,
        ]);
    }
}
