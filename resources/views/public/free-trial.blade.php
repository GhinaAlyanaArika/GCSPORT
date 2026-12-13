@extends('layouts.app')

@section('title', 'Coba Gratis')
@section('cta_mode', 'none')

@section('content')
<section class="page-hero">
    <div class="gcs-container">
        <div class="eyebrow">Coba Gratis &bull; {{ $program->nama ?? 'Pencak Silat' }}</div>
        <h1>Kenali {{ $program->nama ?? 'Pencak Silat' }} <span class="text-yellow">Sebelum Memulai.</span></h1>
        <p>Kenali pelatih, lingkungan, dan metode latihan {{ $program->nama ?? 'Pencak Silat' }} untuk menilai kecocokan program bagi anak Anda.</p>
        <a href="{{ route('register', ['type' => 'trial']) }}" class="btn-gcs lg mt-4">Daftar Coba Gratis <i class="bi bi-arrow-up-right"></i></a>
    </div>
</section>

<section class="section">
    <div class="gcs-container">
        <div class="row g-4">
            @foreach ([
                ['bi-people-fill', 'Kenali Pelatih & Lingkungan', 'Bertemu langsung dengan pelatih dan melihat suasana tempat latihan, sehingga Anda dan anak merasa yakin sejak hari pertama.'],
                ['bi-lightning-charge-fill', 'Kenali Metode Latihan', 'Rasakan bagaimana gerakan dasar Silat diajarkan secara bertahap, disiplin, dan tetap menyenangkan bagi pemula.'],
                ['bi-hand-thumbs-up-fill', 'Nilai Kecocokan Program', 'Orang tua dapat menilai apakah program ini sesuai dengan kebutuhan, minat, dan kenyamanan anak sebelum memilih paket.'],
            ] as $i => [$ikon, $judul, $teks])
                <div class="col-md-4 reveal d{{ $i + 1 }}">
                    <div class="benefit"><div class="ic"><i class="bi {{ $ikon }}"></i></div><h3>{{ $judul }}</h3><p>{{ $teks }}</p></div>
                </div>
            @endforeach
        </div>

        <div class="card-gcs yellow mt-4 reveal">
            <div class="d-flex gap-3 align-items-start">
                <i class="bi bi-info-circle-fill fs-4"></i>
                <div>
                    <strong>Ketentuan Coba Gratis Pencak Silat</strong>
                    <p class="muted mt-1" style="font-size:.9rem">Coba Gratis berlaku untuk <strong>3 kali pertemuan</strong> (maksimal periode 1 minggu) dan hanya dapat didaftarkan satu kali oleh orang tua/wali. Jadwal sesi dapat langsung dipantau melalui halaman Cek Status.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section bg-white-gcs" style="border-top:1px solid var(--gcs-line)">
    <div class="gcs-container">
        <div class="eyebrow reveal">Langkah Pertama Anda</div>
        <h2 class="section-title mb-5 reveal">Mulai dengan Tiga Langkah.</h2>
        <div class="steps">
            @foreach ([['01', 'Isi formulir', 'Lengkapi data singkat pendaftar melalui formulir Coba Gratis Pencak Silat.'], ['02', 'Pantau di Cek Status', 'Cek jadwal sesi latihan Anda langsung melalui halaman Cek Status menggunakan nomor pendaftaran.'], ['03', 'Ikuti latihan sesuai jadwal', 'Datang pada jadwal yang sudah dipilih dan rasakan pengalaman berlatih langsung.']] as $i => [$no, $j, $t])
                <div class="step reveal d{{ $i + 1 }}"><div class="no">{{ $no }}</div><h3>{{ $j }}</h3><p>{{ $t }}</p></div>
            @endforeach
        </div>
    </div>
</section>

@include('public.partials.faq', [
    'faqId' => 'faqTrial',
    'judul' => 'Pertanyaan Seputar Coba Gratis.',
    'faqs'  => [
        ['Berapa lama Coba Gratis berlangsung?', 'Coba Gratis berlaku untuk 3 kali pertemuan, sehingga anak punya cukup waktu untuk mengenal pelatih, lingkungan, dan metode latihan.'],
        ['Apakah Coba Gratis bisa didaftarkan lebih dari sekali?', 'Coba Gratis hanya dapat didaftarkan satu kali oleh orang tua/wali.'],
        ['Bagaimana jadwal Coba Gratis ditentukan?', 'Setelah formulir terkirim, Anda mendapatkan nomor pendaftaran (TRL-...) untuk memantau jadwal sesi latihan melalui halaman Cek Status.'],
        ['Setelah Coba Gratis, bagaimana cara lanjut jadi anggota?', 'Buka halaman Program, lalu klik Daftar Sekarang dan pilih paket latihan yang sesuai.'],
    ],
])
@endsection
