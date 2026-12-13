@extends('layouts.app')

@section('title', 'Memberships')

@section('content')
<section class="page-hero">
    <div class="gcs-container">
        <div class="eyebrow">Memberships &bull; Silat</div>
        <h1>Pilih Paket Latihan <span class="text-yellow">yang Sesuai.</span></h1>
        <p>Tentukan ritme latihan Silat anak Anda melalui pilihan paket bulanan.</p>
    </div>
</section>

<section class="section">
    <div class="gcs-container">
        @if ($paketList->isEmpty())
            <p class="muted">Paket belum tersedia saat ini.</p>
        @else
            <div class="row g-4">
                @foreach ($paketList as $paket)
                    <div class="col-md-6 reveal d{{ $loop->iteration }}">@include('public.partials.paket-card', ['paket' => $paket])</div>
                @endforeach
            </div>
        @endif

        @if ($registrasi)
            <div class="card-gcs yellow mt-4 reveal">
                <div class="d-flex gap-3 align-items-start">
                    <i class="bi bi-receipt fs-4"></i>
                    <div>
                        <strong>Biaya registrasi awal {{ \App\Helpers\Gcs::rupiah($registrasi->harga) }}</strong>
                        <p class="muted mt-1" style="font-size:.9rem">Dibayar satu kali saat pertama mendaftar, terpisah dari iuran paket bulanan.</p>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>

<section class="section bg-white-gcs" style="border-top:1px solid var(--gcs-line)">
    <div class="gcs-container">
        <div class="row g-5">
            <div class="col-lg-4 reveal">
                <div class="eyebrow">FAQ</div>
                <h2 class="section-title">Ragu Memilih Paket? Mulai dari Sini.</h2>
            </div>
            <div class="col-lg-8 reveal d2">
                <div class="accordion gcs-faq" id="faq">
                    @foreach ([
                        ['Bagaimana cara memilih paket?', 'Paket sesuai frekuensi latihan yang diinginkan. Paket 1 untuk 1 kali latihan per minggu, cocok untuk pemula yang ingin mencoba ritme santai. Paket 2 untuk 2 kali latihan per minggu, cocok untuk anak yang ingin berkembang lebih cepat. Belum yakin? Ikut Coba Gratis dulu.'],
                        ['Bagaimana cara mendaftar?', 'Klik tombol "Pilih Paket" pada paket yang Anda inginkan, lalu isi formulir pendaftaran. Setelah itu Anda menerima nomor registrasi, invoice, dan halaman untuk mengunggah bukti pembayaran.'],
                        ['Bagaimana konfirmasi jadwal latihan?', 'Setelah mendaftar dan pembayaran terkonfirmasi, admin akan menghubungi Anda lewat WhatsApp untuk memastikan jadwal. Anda juga dapat memantau status kapan saja lewat halaman Cek Status.'],
                        ['Apakah harga bisa berubah di masa depan?', 'Harga paket dikelola sebagai data master oleh admin. Jika di kemudian hari ada perubahan, harga terbaru akan selalu tampil di halaman ini.'],
                    ] as $i => [$tanya, $jawab])
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button {{ $i ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#faq{{ $i }}">{{ $tanya }}</button>
                            </h3>
                            <div id="faq{{ $i }}" class="accordion-collapse collapse {{ $i ? '' : 'show' }}" data-bs-parent="#faq">
                                <div class="accordion-body">{{ $jawab }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
