@extends('layouts.app')

@section('title', 'Sekolah Motorik & Bela Diri Anak')

@section('content')

{{-- ============ HERO (full gambar) ============ --}}
<section class="hero hero-full">
    <div class="hero-bg" aria-hidden="true">
        <img src="{{ asset('images/hero-silat.jpg') }}" alt="Latihan Pencak Silat Golden Combat Sport">
    </div>
    <div class="gcs-container">
        <div class="hero-copy reveal">
            <div class="eyebrow on-dark">Golden Combat Sport</div>
            <h1 class="hero-title">GCS</h1>
            <div class="hero-sub">Golden Combat Sport</div>
                        <p class="hero-desc">Sekolah motorik &amp; bela diri. Bangun keberanian, disiplin, dan percaya diri sejak dini.</p>
            <div class="cta">
                <a href="{{ route('register', ['type' => 'trial']) }}" class="btn-gcs-outline lg">Coba Gratis <i class="bi bi-arrow-up-right"></i></a>
                <a href="{{ route('register') }}" class="btn-gcs lg">Daftar Sekarang <i class="bi bi-arrow-up-right"></i></a>
            </div>
        </div>
    </div>
</section>

{{-- ============ MARQUEE ============ --}}
<div class="marquee" aria-hidden="true">
    <div class="track">
        @for ($i = 0; $i < 2; $i++)
            <span>Disiplin</span><span>Keberanian</span><span>Percaya Diri</span><span>Sportivitas</span><span>Karakter Kuat</span><span>Motorik Sehat</span>
        @endfor
    </div>
</div>

{{-- ============ MANFAAT ============ --}}
<section class="section">
    <div class="gcs-container">
        <div class="eyebrow">Lebih dari sekadar gerakan</div>
        <div class="row g-3 g-lg-4">
            @foreach ([
                ['bi-shield-check', 'Kedisiplinan', 'Belajar tepat waktu, hormat pada pelatih, dan taat aturan latihan.'],
                ['bi-bullseye', 'Kemampuan Motorik', 'Koordinasi, keseimbangan, dan kelincahan terlatih lewat gerakan dasar.'],
                ['bi-person-arms-up', 'Percaya Diri', 'Berani tampil dan mengambil keputusan, di dalam maupun di luar arena.'],
                ['bi-lightning-charge', 'Aktivitas Fisik Positif', 'Mengganti layar dengan gerak: sehat, bugar, dan menyenangkan.'],
            ] as $i => [$ikon, $judul, $teks])
                <div class="col-sm-6 col-lg-3 reveal d{{ ($i % 3) + 1 }}">
                    <div class="benefit">
                        <div class="ic"><i class="bi {{ $ikon }}"></i></div>
                        <h3>{{ $judul }}</h3>
                        <p>{{ $teks }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ STATISTIK (Realtime & Bergerak dari Database Admin) ============ --}}
@php
    $siswaAktifCount = \App\Models\Pendaftar::where('status', 'Aktif')->count();
    $trialCount = \App\Models\Pendaftar::where('tipe', 'free_trial')->count();
    $regulerCount = \App\Models\Pendaftar::where('tipe', 'reguler')->count();
    $totalPendaftarCount = \App\Models\Pendaftar::count();
@endphp
<section class="stats" data-stats-url="{{ route('public-stats') }}">
    <div class="gcs-container">
        <div class="row g-4 text-center">
            <div class="col-6 col-md-3 stat"><div class="num"><span data-count="{{ $siswaAktifCount }}" data-stat-key="siswa_aktif">0</span>+</div><div class="lbl">Siswa Aktif Terdaftar</div></div>
            <div class="col-6 col-md-3 stat"><div class="num"><span data-count="{{ $regulerCount }}" data-stat-key="anggota_reguler">0</span>+</div><div class="lbl">Total Anggota Bergabung</div></div>
            <div class="col-6 col-md-3 stat"><div class="num"><span data-count="{{ $trialCount }}" data-stat-key="pendaftar_trial">0</span>+</div><div class="lbl">Peserta Coba Gratis</div></div>
            <div class="col-6 col-md-3 stat"><div class="num"><span data-count="{{ $totalPendaftarCount }}" data-stat-key="total_pendaftar">0</span>+</div><div class="lbl">Total Pendaftaran Masuk</div></div>
        </div>
    </div>
</section>

{{-- ============ TENTANG ============ --}}
<section class="section">
    <div class="gcs-container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6 reveal">
                <div class="about-frame">
                    <div class="ph"><img src="{{ asset('images/silat-kids.jpg') }}" alt="Siswa Pencak Silat Golden Combat Sports berlatih bersama pelatih" loading="lazy"></div>
                    <div class="badge-float">Train Hard,<br>Build Character</div>
                </div>
            </div>
            <div class="col-lg-6 reveal d2">
                <div class="eyebrow">Tentang Kami</div>
                <h2 class="section-title">Golden Combat Sports.</h2>
                <p class="muted mt-3">Sekolah pencak silat modern untuk anak-anak yang ingin berlatih dengan disiplin, sportif, dan berani. Kami menggabungkan teknik pencak silat tradisional dan metode latihan modern untuk membangun karakter positif anak sejak dini.</p>
                <ul class="checklist">
                    <li><i class="bi bi-check-lg"></i> Dilatih pelatih berpengalaman dari Pencak Silat Merpati Putih</li>
                    <li><i class="bi bi-check-lg"></i> Kelompok latihan khusus anak usia 6–15 tahun</li>
                    <li><i class="bi bi-check-lg"></i> Pendaftaran online, pembayaran transparan, status bisa dicek kapan saja</li>
                </ul>
                <a href="{{ route('about') }}" class="btn-gcs-light mt-4">Kenali Kami <i class="bi bi-arrow-up-right"></i></a>
            </div>
        </div>
    </div>
</section>

{{-- ============ PROGRAM PENCAK SILAT (2-Kolom Seimbang) ============ --}}
@php
    $silatProgram = $programs->filter(fn ($p) => $p->isAktif())->first() ?? $programs->first();
@endphp
<section class="section bg-dark-gcs" id="program">
    <div class="gcs-container">
        <div class="section-head reveal">
            <div>
                <div class="eyebrow on-dark">Program Utama Kami</div>
                <h2 class="section-title">Pencak Silat Anak &amp; Remaja.</h2>
            </div>
            <a href="{{ route('program.index') }}" class="btn-gcs-outline">Lihat Paket <i class="bi bi-arrow-up-right"></i></a>
        </div>
        @if ($silatProgram)
            <div class="row g-4 align-items-center reveal d1">
                <div class="col-lg-5">
                    <div style="border-radius:14px;overflow:hidden;border:1px solid rgba(245,235,24,.35);aspect-ratio:4/3;position:relative">
                        <img src="{{ $silatProgram->foto_url ?: asset('images/hero-silat.jpg') }}" alt="{{ $silatProgram->nama }}" style="width:100%;height:100%;object-fit:cover;object-position:center 25%;filter:contrast(1.04) brightness(0.96)">
                        <span class="pill aktif" style="position:absolute;top:14px;left:14px">{{ $silatProgram->usia ?: 'Usia 6–15 Tahun' }}</span>
                    </div>
                </div>
                <div class="col-lg-7">
                    <h3 style="font-size:clamp(1.6rem,3vw,2.2rem);color:#fff;margin-bottom:.75rem">{{ $silatProgram->nama }} — Pembentukan Karakter &amp; Motorik</h3>
                    <p style="color:#d4d4d4;font-size:.95rem;margin-bottom:1.25rem">{{ $silatProgram->deskripsi_singkat ?: 'Latihan pencak silat terstruktur yang menggabungkan teknik tradisional dan pembinaan fisik modern untuk anak usia 6–15 tahun.' }}</p>
                    <div class="row g-3 mb-4">
                        <div class="col-sm-6">
                            <div class="p-3 rounded-3" style="background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.1)">
                                <strong style="color:var(--gcs-yellow);font-size:.88rem;display:block;margin-bottom:2px"><i class="bi bi-shield-check me-1"></i> Teknik &amp; Jurus Terarah</strong>
                                <span style="font-size:.8rem;color:#bdbdbd">Kuda-kuda, tangkisan, pukulan, dan tendangan sesuai tingkatan usia.</span>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 rounded-3" style="background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.1)">
                                <strong style="color:var(--gcs-yellow);font-size:.88rem;display:block;margin-bottom:2px"><i class="bi bi-heart-pulse me-1"></i> Aman &amp; Terawasi Pelatih</strong>
                                <span style="font-size:.8rem;color:#bdbdbd">Matras standar, pemanasan terukur, dan pengawasan langsung Coach.</span>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 rounded-3" style="background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.1)">
                                <strong style="color:var(--gcs-yellow);font-size:.88rem;display:block;margin-bottom:2px"><i class="bi bi-calendar2-week me-1"></i> Pilihan Paket &amp; Jadwal</strong>
                                <span style="font-size:.8rem;color:#bdbdbd">Tersedia pilihan 1x atau 2x latihan per minggu — jadwal sesi lengkap tertera di kalender bawah.</span>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 rounded-3" style="background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.1)">
                                <strong style="color:var(--gcs-yellow);font-size:.88rem;display:block;margin-bottom:2px"><i class="bi bi-award me-1"></i> Uji Coba Gratis (3x Sesi)</strong>
                                <span style="font-size:.8rem;color:#bdbdbd">Orang tua bisa menilai kecocokan program sebelum mendaftar paket.</span>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('register') }}" class="btn-gcs">Daftar Sekarang <i class="bi bi-arrow-up-right"></i></a>
                        <a href="{{ route('free-trial') }}" class="btn-gcs-outline">Pelajari Coba Gratis</a>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>

{{-- ============ CARA DAFTAR ============ --}}
<section class="section">
    <div class="gcs-container">
        <div class="text-center mb-5 reveal">
            <div class="eyebrow">Langkah pertama Anda</div>
            <h2 class="section-title d-block">Mulai dengan Tiga Langkah.</h2>
        </div>
        <div class="steps">
            @foreach ([
                ['01', 'Isi formulir', 'Lengkapi data anak dan orang tua/wali lewat formulir pendaftaran online — hanya 3 langkah singkat.'],
                ['02', 'Verifikasi & Pembayaran', 'Pantau status pendaftaran, rincian tagihan, dan konfirmasi jadwal langsung melalui halaman Cek Status.'],
                ['03', 'Ikuti latihan', 'Datang sesuai jadwal yang dipilih, kenakan pakaian latihan, dan mulai perjalanan anak Anda.'],
            ] as $i => [$no, $judul, $teks])
                <div class="step reveal d{{ $i + 1 }}">
                    <div class="no">{{ $no }}</div>
                    <h3>{{ $judul }}</h3>
                    <p>{{ $teks }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ GALERI ============ --}}
<section class="section tight">
    <div class="gcs-container">
        <div class="section-head reveal">
            <div>
                <div class="eyebrow">Galeri Latihan</div>
                <h2 class="section-title">Seru, Disiplin, Penuh Semangat.</h2>
            </div>
        </div>
        <div class="gallery reveal d1">
            <div class="g g1"><img src="{{ asset('images/silat-about.jpg') }}" alt="Studio latihan Pencak Silat Golden Combat Sports" loading="lazy"><div class="cap">Fasilitas latihan modern &amp; nyaman</div></div>
            <div class="g"><img src="{{ asset('images/gallery-1.jpg') }}" alt="Latihan tendangan dengan target pad" loading="lazy"><div class="cap">Latihan tendangan dengan pad</div></div>
            <div class="g"><img src="{{ asset('images/gallery-3.jpg') }}" alt="Siswa berfoto bersama setelah latihan" loading="lazy"><div class="cap">Selesai latihan, tetap kompak</div></div>
        </div>
    </div>
</section>

{{-- ============ KEANGGOTAAN ============ --}}
<section class="section">
    <div class="gcs-container">
        <div class="section-head reveal">
            <div>
                <div class="eyebrow">Pilihan Keanggotaan</div>
                <h2 class="section-title">Pilih Ritme Latihanmu.</h2>
            </div>
            <span class="muted" style="font-size:.85rem">Paket latihan bulanan</span>
        </div>
        @if ($paketList->isEmpty())
            <p class="muted">Paket belum tersedia.</p>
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

{{-- ============ JADWAL ============ --}}
<section class="section bg-white-gcs" style="border-block:1px solid var(--gcs-line)">
    <div class="gcs-container">
        <div class="section-head reveal">
            <div>
                <div class="eyebrow">Agenda</div>
                <h2 class="section-title">Jadwal Latihan.</h2>
                <p class="muted mt-2" style="font-size:.9rem">Klik tanggal bertanda titik untuk melihat detail sesi latihan.</p>
            </div>
        </div>
        @include('public.partials.kalender', ['jadwalList' => $jadwalList])
    </div>
</section>

{{-- ============ PELATIH ============ --}}
@if ($pelatih)
<section class="section">
    <div class="gcs-container">
        <div class="eyebrow reveal">Pelatih</div>
        <h2 class="section-title mb-4 reveal">Kenali Pelatih Kami.</h2>
        <div class="coach-card reveal d1">
            <div class="ph"><img src="{{ $pelatih->foto_url }}" alt="Foto {{ $pelatih->nama }}" loading="lazy"></div>
            <div class="txt">
                <div>
                    <div class="role">{{ $pelatih->jabatan }}</div>
                    <h3>{{ $pelatih->nama }}</h3>
                </div>
                <p class="quote">{{ $pelatih->ringkasan }}</p>
                <div class="coach-meta">
                    @if ($pelatih->perguruan)<span class="chip"><i class="bi bi-patch-check-fill"></i> {{ $pelatih->perguruan }}</span>@endif
                    @if (count($pelatih->daftar_sekolah))<span class="chip"><i class="bi bi-building"></i> {{ count($pelatih->daftar_sekolah) }} sekolah binaan</span>@endif
                    @if (count($pelatih->daftar_pencapaian))<span class="chip"><i class="bi bi-trophy-fill"></i> Juara 3 Paku Bumi Open 2020</span>@endif
                </div>
                <div><a href="{{ route('pelatih.show', $pelatih->slug) }}" class="btn-gcs">Lihat Profil Lengkap <i class="bi bi-arrow-up-right"></i></a></div>
            </div>
        </div>
    </div>
</section>
@endif

@endsection
