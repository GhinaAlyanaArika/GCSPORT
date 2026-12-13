@extends('layouts.app')

@section('title', 'Cek Status Pendaftaran')
@section('cta_mode', 'none')

@section('content')
<section class="section">
    <div class="gcs-container" style="max-width:860px">
        <div class="eyebrow">Cek Status</div>
        <h1 class="section-title">Cek Status <span class="hl-box">Pendaftaran</span></h1>
        <p class="muted mt-3 mb-4" style="font-size:.92rem">Berlaku untuk pendaftaran <strong>Anggota Reguler (GCS-...)</strong> maupun <strong>Coba Gratis (TRL-...)</strong>.</p>

        <div class="d-flex flex-wrap gap-2 mb-3">
            <a href="{{ route('cek-status') }}" class="{{ $modeCari === 'kode' ? 'btn-gcs sm' : 'btn-gcs-light sm' }}">Cek dengan Nomor Pendaftaran</a>
            <a href="{{ route('cek-status', ['mode' => 'lupa']) }}" class="{{ $modeCari === 'lupa' ? 'btn-gcs sm' : 'btn-gcs-light sm' }}">Lupa Nomor Pendaftaran?</a>
        </div>

        @if ($modeCari === 'lupa')
            <form method="GET" action="{{ route('cek-status') }}" class="form-shell gcs-form mb-4">
                <input type="hidden" name="mode" value="lupa">
                <div class="row g-2 align-items-end">
                    <div class="col-md-4">
                        <label for="nama_anak" class="form-label">Nama Lengkap Anak <span class="req">*</span></label>
                        <input type="text" name="nama_anak" id="nama_anak" value="{{ $nama_anak }}" class="form-control" placeholder="Sesuai formulir" required>
                    </div>
                    <div class="col-md-3">
                        <label for="wa_full" class="form-label">Nomor WhatsApp Terdaftar <span class="req">*</span></label>
                        <input type="text" name="wa_full" id="wa_full" value="{{ $wa_full }}" class="form-control" placeholder="081807851183" inputmode="numeric" required>
                    </div>
                    <div class="col-md-3">
                        <label for="tanggal_lahir" class="form-label">Tanggal Lahir Anak <span class="req">*</span></label>
                        <input type="date" name="tanggal_lahir" id="tanggal_lahir" value="{{ $tanggal_lahir }}" class="form-control" required>
                    </div>
                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn-gcs flex-grow-1">Cari <i class="bi bi-search"></i></button>
                        @if ($submitted)
                            <a href="{{ route('cek-status', ['mode' => 'lupa']) }}" class="btn-gcs-light" title="Reset"><i class="bi bi-arrow-counterclockwise"></i></a>
                        @endif
                    </div>
                </div>
                <div class="form-text mt-2">Masukkan nama lengkap anak, WhatsApp terdaftar, dan tanggal lahir anak untuk memulihkan nomor pendaftaran.</div>
            </form>
        @else
            <form method="GET" action="{{ route('cek-status') }}" class="form-shell gcs-form mb-4">
                <div class="row g-2 align-items-end">
                    <div class="col-md-4">
                        <label for="q" class="form-label">Nomor Pendaftaran <span class="req">*</span></label>
                        <input type="text" name="q" id="q" value="{{ $q }}" class="form-control" placeholder="Contoh: GCS-26-491827-3" required>
                    </div>
                    <div class="col-md-3">
                        <label for="tanggal_lahir_kode" class="form-label">Tanggal Lahir Anak <span class="req">*</span></label>
                        <input type="date" name="tanggal_lahir" id="tanggal_lahir_kode" value="{{ $tanggal_lahir }}" class="form-control" required>
                    </div>
                    <div class="col-md-2">
                        <label for="wa_last4" class="form-label">4 Digit Akhir WA <span class="req">*</span></label>
                        <input type="text" name="wa_last4" id="wa_last4" value="{{ $wa_last4 }}" maxlength="4" minlength="4" inputmode="numeric" class="form-control" placeholder="1234" required>
                    </div>
                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn-gcs flex-grow-1">Cek Status <i class="bi bi-search"></i></button>
                        @if ($submitted)
                            <a href="{{ route('cek-status') }}" class="btn-gcs-light" title="Reset"><i class="bi bi-arrow-counterclockwise"></i></a>
                        @endif
                    </div>
                </div>
                <div class="form-text mt-2">Masukkan ketiga data sesuai formulir pendaftaran untuk menampilkan status dan tagihan.</div>
            </form>
        @endif

        @if ($rateLimited)
            <x-alert type="danger">Terlalu banyak percobaan gagal. Silakan tunggu 10 menit sebelum mencoba kembali atau <a href="{{ $kontak->whatsapp }}" target="_blank" rel="noopener"><u>hubungi admin</u></a>.</x-alert>
        @elseif ($mode === 'need_fields')
            <x-alert type="warning">Lengkapi seluruh kolom bertanda wajib (*) agar sistem dapat memverifikasi data Anda.</x-alert>
        @elseif ($submitted && (($modeCari === 'kode' && $hasil->isEmpty()) || ($modeCari === 'lupa' && $recovered->isEmpty())))
            <x-alert type="warning">Data tidak cocok. Periksa kembali isian Anda, atau <a href="{{ $kontak->whatsapp }}" target="_blank" rel="noopener"><u>hubungi admin</u></a>.</x-alert>
        @endif

        @foreach ($recovered as $rec)
            <div class="card-gcs mb-3">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div>
                        <div class="muted small">{{ $rec->is_trial ? 'Coba Gratis' : 'Anggota Reguler' }} · Terdaftar {{ \App\Helpers\Gcs::tanggal($rec->created_at) }}</div>
                        <h2 style="font-size:1.35rem;margin:.2rem 0">{{ $rec->no_registrasi }}</h2>
                        <div class="small muted">Atas nama <strong>{{ $rec->nama_lengkap }}</strong></div>
                    </div>
                    <a href="{{ route('cek-status', ['q' => $rec->no_registrasi, 'tanggal_lahir' => $tanggal_lahir]) }}" class="btn-gcs sm">Buka Cek Status <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        @endforeach

        @foreach ($hasil as $p)
            @php
                $invoice = $p->invoice->sortByDesc('id')->first();
                $urutan = ['Menunggu Review' => 1, 'Menunggu Pembayaran' => 1, 'Perlu Verifikasi' => 2, 'Aktif' => 3];
                $tahap = $urutan[$p->status] ?? 0;
                $waDigits = preg_replace('/\D+/', '', (string) $p->whatsapp);
                $waMasked = strlen($waDigits) >= 6 ? substr($waDigits, 0, 4) . '-****-' . substr($waDigits, -4) : $p->whatsapp;
            @endphp
            <div class="card-gcs mb-3">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                    <div>
                        <div class="muted small">{{ $p->no_registrasi }} · {{ $p->is_trial ? 'Coba Gratis (Maks. 3x / 1 Minggu)' : 'Anggota Reguler' }} · WA: {{ $waMasked }}</div>
                        <h2 style="font-size:1.6rem">{{ $p->nama_lengkap }}</h2>
                    </div>
                    <x-status-badge :status="$p->status" />
                </div>

                <div class="row g-3 mb-3" style="font-size:.88rem">
                    <div class="col-sm-4"><div class="muted small">Program</div><strong>{{ $p->program->nama ?? 'Pencak Silat' }}</strong></div>
                    <div class="col-sm-4"><div class="muted small">Paket</div><strong>{{ $p->paket->nama ?? ($p->is_trial ? 'Coba Gratis' : '-') }}</strong></div>
                    <div class="col-sm-4"><div class="muted small">Tanggal Daftar</div><strong>{{ \App\Helpers\Gcs::tanggal($p->created_at) }}</strong></div>
                </div>

                @if ($p->status === 'Ditolak')
                    <x-alert type="danger">Pendaftaran ini ditolak. Hubungi admin untuk informasi lebih lanjut.</x-alert>
                @else
                    <div class="track">
                        <div class="track-item {{ $tahap >= 1 ? 'done' : '' }}"><div class="dot"><i class="bi bi-check"></i></div><div><div class="tt">Pendaftaran Tercatat</div><div class="ds">Data anak dan nomor pendaftaran tersimpan di sistem.</div></div></div>
                        <div class="track-item {{ $tahap >= 2 ? 'done' : ($tahap === 1 ? 'now' : '') }}"><div class="dot"><i class="bi bi-wallet2"></i></div><div><div class="tt">{{ $p->is_trial ? 'Sesi Coba Gratis' : 'Verifikasi Pembayaran' }}</div><div class="ds">{{ $p->is_trial ? 'Silakan hadir sesuai jadwal latihan untuk menilai kecocokan program.' : 'Bayar via transfer/QRIS/tunai, lalu admin memverifikasi pembayaran.' }}</div></div></div>
                        <div class="track-item {{ $tahap >= 3 ? 'done' : ($tahap === 2 ? 'now' : '') }}"><div class="dot"><i class="bi bi-person-check"></i></div><div><div class="tt">{{ $p->is_trial ? 'Siap Lanjut Paket' : 'Aktif Sebagai Siswa' }}</div><div class="ds">Mengikuti latihan Pencak Silat sesuai jadwal rutin.</div></div></div>
                    </div>
                @endif

                <div class="d-flex flex-wrap gap-2 mt-3">
                    @if (! $p->is_trial && $invoice)
                        <div class="w-100 small muted">Tagihan terbaru ({{ $invoice->no_invoice }}): <strong style="color:#000">{{ \App\Helpers\Gcs::rupiah($invoice->total) }}</strong> ({{ $invoice->status }})</div>
                        @if ($invoice->status !== 'Lunas')
                            <a href="{{ route('pembayaran.show', $p->token) }}" class="btn-gcs sm">Bayar / Kirim Bukti</a>
                        @endif
                        <a href="{{ route('invoice.show', $p->token) }}" class="btn-gcs-light sm">Lihat Invoice &amp; Unduh Struk</a>
                    @elseif ($p->is_trial)
                        <a href="{{ route('register', ['program' => $p->program?->slug]) }}" class="btn-gcs sm">Daftar Sekarang <i class="bi bi-arrow-up-right"></i></a>
                    @endif
                </div>

                @if (! $p->is_trial && $p->status === 'Aktif' && $paketBulanan->isNotEmpty() && (!$invoice || $invoice->status === 'Lunas'))
                    <div class="mt-4 pt-3" style="border-top:1px solid var(--gcs-line)">
                        <strong style="font-size:.92rem;display:block;margin-bottom:.5rem">Perpanjang Paket Latihan (Tanpa Daftar Ulang)</strong>
                        <form method="POST" action="{{ route('cek-status.perpanjang') }}" class="row g-2 align-items-end">
                            @csrf
                            <input type="hidden" name="token" value="{{ $p->token }}">
                            <div class="col-sm-5">
                                <label class="form-label small">Pilih Paket</label>
                                <select name="paket_id" class="form-select form-select-sm" required>
                                    @foreach ($paketBulanan as $pk)
                                        <option value="{{ $pk->id }}" @selected($p->paket_id === $pk->id)>{{ $pk->nama }} — {{ \App\Helpers\Gcs::rupiah($pk->harga) }}/bln</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-sm-4">
                                <label class="form-label small">Durasi Perpanjangan</label>
                                <select name="durasi_bulan" class="form-select form-select-sm" required>
                                    <option value="1">1 Bulan</option>
                                    <option value="3">3 Bulan</option>
                                    <option value="6">6 Bulan</option>
                                    <option value="12">12 Bulan</option>
                                </select>
                            </div>
                            <div class="col-sm-3">
                                <button type="submit" class="btn-gcs sm w-100">Buat Tagihan</button>
                            </div>
                        </form>
                    </div>
                @endif
            </div>
        @endforeach
    </div>
</section>
@endsection
