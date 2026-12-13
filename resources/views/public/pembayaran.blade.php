@extends('layouts.app')

@section('title', 'Pembayaran')
@section('cta_mode', 'none')

@section('content')
@php
    $menunggu = $pendaftar->pembayaran->firstWhere('status', 'Menunggu Konfirmasi');
    $lunas = $invoice && $invoice->status === 'Lunas';
@endphp
<section class="section">
    <div class="gcs-container" style="max-width:860px">
        <div class="eyebrow">Pembayaran</div>
        <h1 class="section-title">Selesaikan <span class="hl-box">Pembayaran</span></h1>
        <p class="muted mt-3 mb-4" style="font-size:.92rem">No. registrasi <strong>{{ $pendaftar->no_registrasi }}</strong> · {{ $pendaftar->nama_lengkap }}</p>

        @if (session('success'))<x-alert type="success">{{ session('success') }}</x-alert>@endif
        @if (session('error'))<x-alert type="danger">{{ session('error') }}</x-alert>@endif

        @if (! $invoice)
            <x-alert type="warning">Invoice belum tersedia. Silakan hubungi admin.</x-alert>
        @else
            <div class="card-gcs mb-3">
                <div class="d-flex justify-content-between flex-wrap gap-2 mb-2">
                    <strong>Rincian Tagihan · {{ $invoice->no_invoice }}</strong>
                    <x-status-badge :status="$invoice->status" />
                </div>
                @foreach ($invoice->items as $item)
                    <div class="d-flex justify-content-between py-2" style="border-bottom:1px solid var(--gcs-line);font-size:.9rem"><span>{{ $item['nama'] }}</span><span>{{ \App\Helpers\Gcs::rupiah($item['jumlah']) }}</span></div>
                @endforeach
                <div class="d-flex justify-content-between pt-3"><strong>Total</strong><strong style="font-family:var(--font-display);font-size:1.6rem">{{ \App\Helpers\Gcs::rupiah($invoice->total) }}</strong></div>
                <a href="{{ route('invoice.show', $pendaftar->token) }}" class="btn-gcs-light sm mt-2"><i class="bi bi-printer"></i> Lihat / cetak invoice</a>
            </div>

            @if ($lunas)
                <x-alert type="success">Pembayaran sudah terkonfirmasi. Status pendaftaran: <strong>{{ $pendaftar->status }}</strong>. Admin akan menghubungi Anda untuk jadwal latihan.</x-alert>
            @elseif ($menunggu)
                <x-alert type="warning">Pembayaran {{ $menunggu->metode === 'tunai' ? 'tunai' : 'transfer' }} Anda <strong>sedang menunggu konfirmasi admin</strong> ({{ $menunggu->no_pembayaran }}).</x-alert>
            @else
                @php($ditolak = $pendaftar->pembayaran->where('status', 'Ditolak')->last())
                @if ($ditolak)
                    <x-alert type="danger">Pembayaran sebelumnya ditolak. Alasan: {{ $ditolak->catatan ?: 'bukti tidak sesuai' }}. Silakan kirim ulang.</x-alert>
                @endif

                <form method="POST" action="{{ route('pembayaran.store', $pendaftar->token) }}" enctype="multipart/form-data" class="form-shell gcs-form" novalidate>
                    @csrf
                    <label class="form-label">Pilih Metode Pembayaran <span class="req">*</span></label>
                    <div class="opt-grid mb-3 @error('metode') is-invalid @enderror">
                        @if ($pengaturan->transfer_aktif)
                            <label class="opt"><input type="radio" name="metode" value="transfer" data-metode required @checked(old('metode') === 'transfer')><span class="box"><strong><i class="bi bi-bank"></i> Transfer Bank</strong><small>Unggah bukti transfer</small></span></label>
                        @endif
                        @if ($pengaturan->tunai_aktif)
                            <label class="opt"><input type="radio" name="metode" value="tunai" data-metode required @checked(old('metode') === 'tunai')><span class="box"><strong><i class="bi bi-cash-coin"></i> Tunai</strong><small>Bayar langsung di lokasi</small></span></label>
                        @endif
                    </div>
                    @error('metode')<div class="invalid-feedback">{{ $message }}</div>@enderror

                    <div data-metode-panel="transfer" style="display:{{ old('metode') === 'transfer' ? 'block' : 'none' }}">
                        <div class="summary-box mb-3">
                            @if ($pengaturan->no_rekening)
                                <div class="r"><span>Bank</span><strong>{{ $pengaturan->nama_bank }}</strong></div>
                                <div class="r"><span>No. Rekening</span><strong>{{ $pengaturan->no_rekening }}</strong></div>
                                <div class="r"><span>Atas Nama</span><strong>{{ $pengaturan->atas_nama }}</strong></div>
                            @else
                                Nomor rekening akan diinformasikan admin lewat WhatsApp. Anda tetap dapat mengunggah bukti transfer di sini setelah membayar.
                            @endif
                        </div>
                        <label class="form-label">Bukti Transfer <span class="req">*</span></label>
                        <div class="upload-zone @error('bukti') border-danger @enderror" data-upload>
                            <i class="bi bi-cloud-arrow-up"></i>
                            <div data-upload-label class="mt-1">Klik untuk memilih foto/PDF bukti transfer</div>
                            <div class="muted small">JPG, PNG, atau PDF · maksimal 5 MB</div>
                            <input type="file" name="bukti" accept=".jpg,.jpeg,.png,.pdf" hidden>
                            <img data-upload-preview alt="Pratinjau bukti" style="display:none">
                        </div>
                        @error('bukti')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>

                    <div data-metode-panel="tunai" style="display:{{ old('metode') === 'tunai' ? 'block' : 'none' }}">
                        <div class="summary-box">
                            <strong>Cara bayar tunai</strong><br>
                            {{ $pengaturan->instruksi_tunai }}<br>
                            @if ($pengaturan->lokasi_tunai)<i class="bi bi-geo-alt"></i> {{ $pengaturan->lokasi_tunai }}@endif
                        </div>
                    </div>

                    <div class="form-nav">
                        <a href="{{ route('register.success', $pendaftar->token) }}" class="muted" style="font-size:.85rem">&larr; Kembali</a>
                        <button type="submit" class="btn-gcs lg">Kirim Pembayaran <i class="bi bi-arrow-up-right"></i></button>
                    </div>
                </form>
            @endif
        @endif
    </div>
</section>
@endsection
