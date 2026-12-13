@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')
<section class="page-hero">
    <div class="gcs-container">
        <div class="eyebrow">Tentang Kami &bull; Sekolah Bela Diri Silat</div>
        <h1>Mengenal <span class="text-yellow">Golden Combat Sports</span></h1>
        <p>Sekolah motorik &amp; bela diri anak yang membangun karakter, kekuatan, dan keberanian sejak dini.</p>
        <a href="{{ route('program.index') }}" class="btn-gcs-outline mt-4">Lihat Program Latihan <i class="bi bi-arrow-up-right"></i></a>
    </div>
</section>

<section class="section" id="profil">
    <div class="gcs-container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-5 reveal">
                <div class="eyebrow">Profil Sekolah</div>
                <h2 class="section-title">Golden Combat Sports.</h2>
                <p class="muted mt-2" style="font-size:.85rem">Sekolah bela diri Silat · Part of Golden Eagles Group</p>
            </div>
            <div class="col-lg-7 reveal d2">
                <p class="mb-3">Golden Combat Sports adalah sekolah bela diri anak di Jakarta Selatan yang berfokus pada pencak silat.</p>
                <p class="muted">Golden Combat merupakan sekolah pencak silat modern yang bertujuan mencetak atlet dan generasi muda yang disiplin, sportif, dan berprestasi. Dengan menggunakan teknik pencak silat tradisional dan metode latihan modern, Golden Combat Sport hadir untuk menanamkan nilai-nilai karakter positif anak sejak dini. Untuk anak usia 6–15 tahun.</p>
            </div>
        </div>
    </div>
</section>

<section class="section bg-white-gcs" id="kegiatan" style="border-block:1px solid var(--gcs-line)">
    <div class="gcs-container">
        <div class="eyebrow reveal">Kegiatan Latihan</div>
        <h2 class="section-title mb-4 reveal">Ruang untuk Berlatih dan Bertumbuh.</h2>
        <div class="row g-4">
            @foreach ([
                ['bi-lightning-charge-fill', 'Teknik Dasar & Jurus', 'Penguatan kuda-kuda, pukulan, tendangan, tangkisan, serta rangkaian jurus baku pencak silat secara bertahap.'],
                ['bi-heart-pulse-fill', 'Fisik & Ketangkasan', 'Latihan kelincahan, keseimbangan, koordinasi motorik, serta daya tahan tubuh yang disesuaikan dengan usia anak.'],
                ['bi-award-fill', 'Mental & Sportivitas', 'Menanamkan rasa hormat kepada pelatih dan sesama, keberanian, serta kesiapan menghadapi tantangan.'],
            ] as $i => [$ikon, $judul, $teks])
                <div class="col-md-4 reveal d{{ $i + 1 }}">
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

<section class="section" id="visi-misi">
    <div class="gcs-container">
        <div class="row g-4">
            <div class="col-lg-5 reveal">
                <div class="about-frame"><div class="ph"><img src="{{ asset('images/silat-about.jpg') }}" alt="Studio latihan Pencak Silat Golden Combat Sports" loading="lazy" style="object-position:center"></div></div>
            </div>
            <div class="col-lg-7 reveal d2">
                <div class="eyebrow">Visi &amp; Misi</div>
                <h2 class="section-title mb-3">Arah Kami Bersama Anak-Anak.</h2>
                <div class="card-gcs yellow mb-3">
                    <strong style="font-family:var(--font-display);font-size:1.15rem">Visi</strong>
                    <p class="mt-1">Menjadi sekolah motorik dan bela diri anak yang membangun karakter, kekuatan, dan keberanian sejak dini.</p>
                </div>
                <div class="card-gcs">
                    <strong style="font-family:var(--font-display);font-size:1.15rem">Misi</strong>
                    <ul class="checklist">
                        <li><i class="bi bi-check-lg"></i> Menyelenggarakan latihan pencak silat yang aman, terstruktur, dan menyenangkan.</li>
                        <li><i class="bi bi-check-lg"></i> Menanamkan disiplin, sopan santun, dan sportivitas dalam setiap sesi.</li>
                        <li><i class="bi bi-check-lg"></i> Mengembangkan kemampuan motorik dan kebugaran anak usia 6–15 tahun.</li>
                        <li><i class="bi bi-check-lg"></i> Membuka program bela diri lain secara bertahap sesuai kebutuhan anak.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

@if ($pelatih)
<section class="section" id="pelatih" style="padding-top:0">
    <div class="gcs-container">
        <div class="eyebrow reveal">Pelatih</div>
        <h2 class="section-title mb-4 reveal">Kenali Pelatih Kami.</h2>
        <div class="reveal d1">@include('public.partials.coach-card', ['pelatih' => $pelatih])</div>
    </div>
</section>
@endif

@endsection
