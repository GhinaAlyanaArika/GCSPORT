@extends('layouts.admin')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')
<div class="mb-4">
    <h2 class="font-display" style="font-size:1.9rem">Halo, {{ auth()->user()->name }} 👋</h2>
    <p class="text-muted mb-0">Ringkasan pendaftaran dan pembayaran Golden Combat Sports hari ini.</p>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3"><div class="stat-card ok"><div class="lbl">Siswa Aktif <span class="ic"><i class="bi bi-person-check"></i></span></div><div class="num">{{ $statistik['aktif'] }}</div><div class="note">Pendaftaran disetujui</div></div></div>
    <div class="col-6 col-xl-3"><div class="stat-card warn"><div class="lbl">Menunggu Pembayaran <span class="ic"><i class="bi bi-hourglass-split"></i></span></div><div class="num">{{ $statistik['menunggu_bayar'] }}</div><div class="note">Perlu ditindaklanjuti</div></div></div>
    <div class="col-6 col-xl-3"><div class="stat-card info"><div class="lbl">Perlu Verifikasi <span class="ic"><i class="bi bi-shield-check"></i></span></div><div class="num">{{ $statistik['perlu_verifikasi'] }}</div><div class="note">Pembayaran menunggu konfirmasi</div></div></div>
    <div class="col-6 col-xl-3"><div class="stat-card"><div class="lbl">Total Pendaftar <span class="ic"><i class="bi bi-people"></i></span></div><div class="num">{{ $statistik['total'] }}</div><div class="note">{{ $statistik['free_trial'] }} di antaranya Free Trial</div></div></div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="a-card h-100">
            <div class="a-title">Pendaftar 6 Bulan Terakhir</div>
            <div class="a-sub">Jumlah pendaftaran masuk per bulan</div>
            <div style="height:260px"><canvas id="grafikPendaftar"></canvas></div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="a-card h-100">
            <div class="a-title">Pemasukan Bulan Ini</div>
            <div class="font-display" style="font-size:2.2rem">{{ \App\Helpers\Gcs::rupiah($statistik['pemasukan_bulan']) }}</div>
            <div class="a-sub">Dari pembayaran terkonfirmasi</div>
            <hr>
            <div class="a-title">Komposisi Status</div>
            @forelse ($perStatus as $status => $jumlah)
                <div class="dl-row"><span><x-status-badge :status="$status" /></span><span>{{ $jumlah }}</span></div>
            @empty
                <p class="text-muted small mb-0">Belum ada data.</p>
            @endforelse
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-xl-7">
        <div class="a-card">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <div><div class="a-title">Pendaftar Terbaru</div><div class="a-sub mb-0">6 pendaftaran terakhir</div></div>
                <a href="{{ route('admin.pendaftar.index') }}" class="btn btn-sm btn-outline-dark">Lihat semua</a>
            </div>
            <div class="table-responsive">
                <table class="table a-table">
                    <thead><tr><th>No. Registrasi</th><th>Nama Anak</th><th>Jenis</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                    @forelse ($terbaru as $p)
                        <tr>
                            <td class="mono">{{ $p->no_registrasi }}</td>
                            <td><strong>{{ $p->nama_lengkap }}</strong><div class="text-muted small">{{ $p->nama_ortu }}</div></td>
                            <td>{{ $p->is_trial ? 'Free Trial' : ($p->paket->nama ?? 'Reguler') }}</td>
                            <td><x-status-badge :status="$p->status" /></td>
                            <td class="text-end"><a href="{{ route('admin.pendaftar.show', $p) }}" class="btn btn-sm btn-outline-dark">Detail</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Belum ada pendaftar.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-xl-5">
        <div class="a-card">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <div><div class="a-title">Menunggu Konfirmasi</div><div class="a-sub mb-0">Pembayaran yang perlu diperiksa</div></div>
                <a href="{{ route('admin.pembayaran.index', ['status' => 'Menunggu Konfirmasi']) }}" class="btn btn-sm btn-outline-dark">Lihat semua</a>
            </div>
            @forelse ($menunggu as $b)
                <div class="d-flex justify-content-between align-items-center py-2" style="border-bottom:1px dashed var(--a-line)">
                    <div>
                        <strong>{{ $b->pendaftar->nama_lengkap ?? '-' }}</strong>
                        <div class="text-muted small">{{ $b->no_pembayaran }} · {{ ucfirst($b->metode) }} · {{ \App\Helpers\Gcs::rupiah($b->jumlah) }}</div>
                    </div>
                    <form method="POST" action="{{ route('admin.pembayaran.konfirmasi', $b) }}" onsubmit="return confirm('Konfirmasi pembayaran ini diterima?')">
                        @csrf @method('PATCH')
                        <button class="btn btn-sm btn-primary">Terima</button>
                    </form>
                </div>
            @empty
                <p class="text-muted small mb-0 py-3">Tidak ada pembayaran yang menunggu. 🎉</p>
            @endforelse
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
    new Chart(document.getElementById('grafikPendaftar'), {
        type: 'bar',
        data: {
            labels: @json($grafikLabel),
            datasets: [{
                label: 'Pendaftar',
                data: @json($grafikData),
                backgroundColor: '#f5eb18',
                borderColor: '#111',
                borderWidth: 2,
                borderRadius: 8
            }]
        },
        options: {
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, ticks: { precision: 0 } }, x: { grid: { display: false } } }
        }
    });
</script>
@endpush
