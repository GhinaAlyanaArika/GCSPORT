@extends('layouts.app')

@section('title', 'Profil ' . ($pelatih->julukan ?: $pelatih->nama))

@section('content')
<section class="page-hero">
    <div class="gcs-container">
        <div class="eyebrow">Profil Pelatih</div>
        <h1>{{ $pelatih->nama }}</h1>
        <p>{{ $pelatih->jabatan }}</p>
    </div>
</section>

<section class="section">
    <div class="gcs-container">
        <div class="profile-grid">
            <aside class="profile-photo reveal">
                <div class="ph"><img src="{{ $pelatih->foto_url }}" alt="Foto {{ $pelatih->nama }}"></div>
            </aside>

            <div class="reveal d1">
                <div class="row g-2 mb-4">
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3" style="background:#111;color:#fff;border-left:4px solid var(--gcs-yellow)">
                            <div style="font-size:.7rem;text-transform:uppercase;letter-spacing:.12em;color:#a3a79f">Pelatih Utama</div>
                            <div style="font-family:var(--font-display);font-size:1.25rem;color:var(--gcs-yellow)">{{ $pelatih->julukan ?: $pelatih->nama }}</div>
                        </div>
                    </div>
                    @if ($pelatih->perguruan)
                        <div class="col-sm-6">
                            <div class="p-3 rounded-3" style="background:#fff;border:1px solid var(--gcs-line);border-left:4px solid #0b0b0b">
                                <div style="font-size:.7rem;text-transform:uppercase;letter-spacing:.12em;color:var(--gcs-muted)">Perguruan &amp; Lisensi</div>
                                <div style="font-family:var(--font-display);font-size:1.15rem;color:#0b0b0b">{{ $pelatih->perguruan }}</div>
                            </div>
                        </div>
                    @endif
                </div>

                <h2 class="section-title mb-3">Profil &amp; Filosofi Kepelatihan</h2>
                @foreach ($pelatih->paragraf as $p)
                    <p class="{{ $loop->first ? 'fs-5' : 'muted' }} mb-3">{{ $p }}</p>
                @endforeach

                @if (count($pelatih->daftar_perjalanan))
                    <h3 class="mt-5" style="font-size:1.7rem">Perjalanan</h3>
                    <div class="timeline">
                        @foreach ($pelatih->daftar_perjalanan as $t)
                            <div class="tl-item">
                                <div class="lb">{{ $t['label'] }}</div>
                                <div class="tx">{{ $t['teks'] }}</div>
                            </div>
                        @endforeach
                    </div>
                @endif

                @if (count($pelatih->daftar_sekolah))
                    <h3 class="mt-5 mb-3" style="font-size:1.7rem">Sekolah Binaan</h3>
                    <div class="school-grid">
                        @foreach ($pelatih->daftar_sekolah as $s)
                            <div class="school"><i class="bi bi-mortarboard-fill"></i> {{ $s }}</div>
                        @endforeach
                    </div>
                @endif

                @if (count($pelatih->daftar_pencapaian))
                    <h3 class="mt-5 mb-3" style="font-size:1.7rem">Pencapaian</h3>
                    @foreach ($pelatih->daftar_pencapaian as $a)
                        <div class="award"><i class="bi bi-trophy-fill"></i><p>{{ $a }}</p></div>
                    @endforeach
                @endif

                <div class="d-flex flex-wrap gap-2 mt-5">
                    <a href="{{ route('register', ['type' => 'trial']) }}" class="btn-gcs lg">Coba Latihan Gratis <i class="bi bi-arrow-up-right"></i></a>
                    <a href="{{ \App\Helpers\Gcs::waLink(null, 'Halo Coach ' . ($pelatih->julukan ?: $pelatih->nama) . ', saya ingin bertanya tentang latihan di Golden Combat Sports.') }}" target="_blank" rel="noopener" class="btn-gcs-light lg"><i class="bi bi-whatsapp"></i> Tanya Coach</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
