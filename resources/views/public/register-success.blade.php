@extends('layouts.app')

@section('title', 'Pendaftaran Berhasil')
@section('cta_mode', 'none')

@section('content')
<section class="section">
    <div class="gcs-container" style="max-width:860px">
        <div class="text-center mb-4">
            <div style="font-size:3.2rem;line-height:1"><i class="bi bi-check-circle-fill"></i></div>
            <h1 class="section-title mt-2">Pendaftaran <span class="hl-box">Berhasil!</span></h1>
            <p class="muted mt-3">Terima kasih, {{ $pendaftar->nama_ortu }}. Simpan nomor registrasi berikut untuk mengecek status pendaftaran.</p>
            <div class="reg-number mt-3"><span>{{ $pendaftar->no_registrasi }}</span><button type="button" data-copy="{{ $pendaftar->no_registrasi }}" aria-label="Salin nomor registrasi"><i class="bi bi-clipboard"></i></button></div>
        </div>

        <div class="card-gcs mb-3">
            <div class="row g-3">
                <div class="col-sm-6"><div class="muted small">Nama anak</div><strong>{{ $pendaftar->nama_lengkap }}</strong></div>
                <div class="col-sm-6"><div class="muted small">Jenis pendaftaran</div><strong>{{ $pendaftar->is_trial ? 'Coba Gratis' : 'Anggota Reguler' }}</strong></div>
                <div class="col-sm-6"><div class="muted small">Program</div><strong>{{ $pendaftar->program->nama ?? '-' }}</strong></div>
                <div class="col-sm-6"><div class="muted small">Status</div><x-status-badge :status="$pendaftar->status" /></div>
                @if ($pendaftar->paket)
                    <div class="col-sm-6"><div class="muted small">Paket</div><strong>{{ $pendaftar->paket->nama }} — {{ \App\Helpers\Gcs::rupiah($pendaftar->paket->harga) }}/bulan</strong></div>
                @endif
                @if ($pendaftar->jadwal)
                    <div class="col-sm-6"><div class="muted small">Sesi diminta</div><strong>{{ $pendaftar->jadwal->hari }}, {{ $pendaftar->jadwal->rentang }}</strong></div>
                @endif
            </div>
        </div>

        @if (! $pendaftar->is_trial && $pendaftar->invoice->isNotEmpty())
            @php($invoice = $pendaftar->invoice->sortByDesc('id')->first())
            <div class="card-gcs yellow mb-3">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div>
                        <div class="muted small">Total pembayaran pertama</div>
                        <div style="font-family:var(--font-display);font-size:2rem">{{ \App\Helpers\Gcs::rupiah($invoice->total) }}</div>
                    </div>
                    <a href="{{ route('pembayaran.show', $pendaftar->token) }}" class="btn-gcs lg">Lanjut ke Pembayaran <i class="bi bi-arrow-up-right"></i></a>
                </div>
            </div>
        @endif

        <div class="card-gcs mb-4">
            <h3 style="font-size:1.3rem" class="mb-3">Langkah selanjutnya</h3>
            <div class="track">
                <div class="track-item done"><div class="dot"><i class="bi bi-check"></i></div><div><div class="tt">Formulir terkirim</div><div class="ds">Data pendaftaran sudah kami terima.</div></div></div>
                @if ($pendaftar->is_trial)
                    <div class="track-item now"><div class="dot"><i class="bi bi-calendar-check"></i></div><div><div class="tt">Jadwal Coba Gratis Tercatat</div><div class="ds">Anda dapat memantau jadwal dan status Coba Gratis kapan saja di halaman Cek Status menggunakan nomor {{ $pendaftar->no_registrasi }}.</div></div></div>
                @else
                    <div class="track-item now"><div class="dot"><i class="bi bi-wallet2"></i></div><div><div class="tt">Lakukan pembayaran</div><div class="ds">Bayar via transfer (unggah bukti) atau tunai di lokasi latihan.</div></div></div>
                    <div class="track-item"><div class="dot"><i class="bi bi-shield-check"></i></div><div><div class="tt">Admin memverifikasi</div><div class="ds">Setelah pembayaran terkonfirmasi, status menjadi Aktif.</div></div></div>
                @endif
                <div class="track-item"><div class="dot"><i class="bi bi-person-walking"></i></div><div><div class="tt">Ikuti latihan</div><div class="ds">Datang sesuai jadwal yang dikonfirmasi admin.</div></div></div>
            </div>
        </div>

        <div class="d-flex flex-wrap gap-2 justify-content-center">
            <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn-gcs-dark"><i class="bi bi-whatsapp"></i> Hubungi Admin via WhatsApp</a>
            @if (! $pendaftar->is_trial)<a href="{{ route('invoice.show', $pendaftar->token) }}" class="btn-gcs-light"><i class="bi bi-receipt"></i> Lihat Invoice</a>@endif
            <a href="{{ route('cek-status', ['q' => $pendaftar->no_registrasi]) }}" class="btn-gcs-light">Cek Status</a>
        </div>
        <p class="muted text-center mt-4" style="font-size:.78rem">Simpan halaman ini. Tautan ini bersifat pribadi, jangan dibagikan kepada orang lain.</p>
    </div>
</section>
@endsection
