@extends('layouts.app')

@section('title', 'Program ' . ($terpilih->nama ?? 'Bela Diri'))

@section('content')
<section class="page-hero" style="padding-bottom:2rem;margin-bottom:0">
    <div class="gcs-container">
        <div class="eyebrow">Program Utama</div>
        <h1>Program Pencak Silat Anak.</h1>
        <p>Golden Combat Sport berfokus penuh pada pembinaan Pencak Silat modern untuk membangun motorik, disiplin, dan karakter anak usia 6–15 tahun.</p>
    </div>
</section>

<section class="bg-dark-gcs" style="padding:1.5rem 0 4.5rem">
    <div class="gcs-container">
        @php($aktifPrograms = $programs->filter(fn ($p) => $p->isAktif()))
        @if ($aktifPrograms->count() > 1)
            <div class="program-grid">
                @foreach ($aktifPrograms as $program)
                    <x-program-tile :program="$program" :selected="$terpilih && $terpilih->id === $program->id" />
                @endforeach
            </div>
        @endif

        {{-- Keterangan program yang diklik --}}
        @if ($terpilih)
            <div class="detail-panel" id="detail">
                <article class="detail-hero">
                    @if ($terpilih->foto_url)
                        <img src="{{ $terpilih->foto_url }}" alt="Program {{ $terpilih->nama }}">
                    @endif
                    <div class="body">
                        @if ($terpilih->isAktif())
                            <span class="pill aktif">● Aktif</span>
                        @else
                            <span class="pill segera">Segera Hadir</span>
                        @endif
                        <h2>{{ $terpilih->nama }}</h2>
                        @foreach ($terpilih->paragraf as $p)
                            <p class="{{ $loop->first ? '' : 'mt-2' }}">{{ $p }}</p>
                        @endforeach
                        <div class="actions">
                            @if ($terpilih->isAktif())
                                <a href="{{ route('register', ['program' => $terpilih->slug]) }}" class="btn-gcs">Daftar Sekarang <i class="bi bi-arrow-up-right"></i></a>
                                <a href="{{ route('register', ['type' => 'trial', 'program' => $terpilih->slug]) }}" class="btn-gcs-outline">Coba Gratis</a>
                            @else
                                <a href="{{ \App\Helpers\Gcs::waLink(null, 'Halo admin, saya ingin tahu kapan program ' . $terpilih->nama . ' dibuka.') }}" target="_blank" rel="noopener" class="btn-gcs"><i class="bi bi-whatsapp"></i> Tanya Jadwal Pembukaan</a>
                                <span class="btn-gcs-outline" style="opacity:.7;cursor:default">Pendaftaran belum dibuka</span>
                            @endif
                        </div>
                    </div>
                </article>

                <div class="detail-side">
                    <div class="fact-row">
                        <div class="fact"><div class="v">{{ $terpilih->asal ?: '—' }}</div><div class="k">Asal</div></div>
                        <div class="fact"><div class="v">{{ $terpilih->usia ?: '6–15 th' }}</div><div class="k">Usia</div></div>
                        <div class="fact"><div class="v">{{ $terpilih->isAktif() ? 'Dibuka' : 'Segera' }}</div><div class="k">Status</div></div>
                    </div>

                    @if (count($terpilih->daftar_manfaat))
                        <div class="info-card">
                            <h4>Manfaat Latihan</h4>
                            <ul>
                                @foreach ($terpilih->daftar_manfaat as $m)
                                    <li><i class="bi bi-check-circle-fill"></i> {{ $m }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if ($terpilih->isAktif() && $jadwalList->isNotEmpty())
                        <div class="info-card">
                            <h4>Jadwal Latihan</h4>
                            <ul>
                                @foreach ($jadwalList as $j)
                                    <li><i class="bi bi-calendar-event"></i> <span><strong style="color:#fff">{{ $j->hari }}</strong> · {{ $j->rentang }}</span></li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @unless ($terpilih->isAktif())
                        <div class="info-card">
                            <h4>Ingin program ini dibuka?</h4>
                            <p style="font-size:.86rem;color:#cfd2ca">Hubungi admin untuk mendapat kabar pertama saat program {{ $terpilih->nama }} dibuka.</p>
                        </div>
                    @endunless
                </div>
            </div>
        @endif
    </div>
</section>

{{-- ============ PAKET & TARIF LATIHAN ============ --}}
<section class="section" id="paket">
    <div class="gcs-container">
        <div class="section-head reveal">
            <div>
                <div class="eyebrow">Paket &amp; Jadwal Latihan</div>
                <h2 class="section-title">Pilih Paket Sesuai Kebutuhan Anak.</h2>
            </div>
            @if ($registrasi)
                <span class="muted" style="font-size:.86rem">Biaya registrasi awal satu kali: <strong style="color:#000">{{ \App\Helpers\Gcs::rupiah($registrasi->harga) }}</strong></span>
            @endif
        </div>
        @if ($paketList->isEmpty())
            <p class="muted">Paket latihan sedang disiapkan oleh admin.</p>
        @else
            <div class="row g-4">
                @foreach ($paketList as $paket)
                    <div class="col-md-6 reveal d{{ $loop->iteration }}">
                        @include('public.partials.paket-card', ['paket' => $paket])
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

@if ($terpilih && $terpilih->isAktif())
@include('public.partials.faq', [
    'faqId' => 'faqProgram',
    'judul' => 'Pertanyaan Seputar Pendaftaran.',
    'faqs'  => [
        ['Bagaimana cara mendaftar?', 'Klik tombol "Daftar Sekarang" di halaman ini, lalu isi formulir pendaftaran 3 langkah. Program sudah terpilih otomatis. Setelah itu Anda menerima nomor registrasi, invoice, dan halaman untuk mengunggah bukti pembayaran.'],
        ['Bagaimana cara memilih paket?', 'Paket dipilih di langkah 3 formulir pendaftaran. Paket 1 untuk 1 kali latihan per minggu, Paket 2 untuk 2 kali latihan per minggu. Belum yakin? Coba Gratis dulu.'],
        ['Bagaimana konfirmasi jadwal latihan?', 'Setelah mendaftar dan pembayaran terkonfirmasi, admin akan menghubungi Anda lewat WhatsApp untuk memastikan jadwal. Anda juga dapat memantau status kapan saja lewat halaman Cek Status.'],
        ['Apakah ada biaya registrasi?', 'Ada biaya registrasi awal yang dibayar satu kali saat pertama mendaftar, terpisah dari iuran paket bulanan. Rinciannya tampil di langkah terakhir formulir.'],
    ],
])
@endif
@endsection