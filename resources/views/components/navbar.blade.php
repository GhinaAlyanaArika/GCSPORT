@php
    // Menu dropdown mengikuti data admin: program aktif bisa diklik, yang "segera hadir" terkunci
    $navPrograms = \App\Models\Program::urut()->get();
    $navPelatih  = \App\Models\Pelatih::query()->first();

    $menuAwal  = [['Beranda', 'home', 'home']];
    $menuAkhir = [
        ['Coba Gratis', 'free-trial', 'free-trial'],
        ['Kontak', 'contact', 'contact*'],
    ];

    $aboutItems = [
        ['Profil Sekolah', route('about')],
    ];
    if ($navPelatih) {
        $aboutItems[] = ['Profil Pelatih', route('pelatih.show', $navPelatih->slug)];
    }
@endphp
{{-- ============ TOPBAR (info kontak) ============ --}}
<div class="topbar">
    <div class="gcs-container">
        <div class="tb-inner">
            <div class="tb-info">
                <a href="{{ $kontak->whatsapp }}" target="_blank" rel="noopener"><i class="bi bi-telephone-fill"></i> {{ $kontak->whatsapp_display }}</a>
                <a href="{{ $kontak->email_gmail }}" target="_blank" rel="noopener" class="tb-hide-sm"><i class="bi bi-envelope-fill"></i> {{ $kontak->email }}</a>
                <a href="{{ $kontak->maps }}" target="_blank" rel="noopener" class="tb-hide-md"><i class="bi bi-geo-alt-fill"></i> {{ $kontak->alamat }}</a>
            </div>
            <div class="tb-social">
                <a href="{{ $kontak->instagram }}" target="_blank" rel="noopener" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                <a href="{{ $kontak->whatsapp }}" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                <a href="{{ $kontak->email_gmail }}" target="_blank" rel="noopener" aria-label="Email"><i class="bi bi-envelope-fill"></i></a>
                <a href="{{ $kontak->maps }}" target="_blank" rel="noopener" aria-label="Lokasi"><i class="bi bi-geo-alt-fill"></i></a>
            </div>
        </div>
    </div>
</div>
<header class="gcs-nav">
    <div class="gcs-container">
        <div class="inner">
            <a href="{{ route('home') }}" class="brand" aria-label="Golden Combat Sport — Beranda">
                <img src="{{ asset('images/logo-gcs.png') }}" alt="Golden Combat Sport">
            </a>

            <nav class="nav-menu" aria-label="Menu utama">
                @foreach ($menuAwal as [$label, $rute, $pola])
                    <a href="{{ route($rute) }}" class="{{ request()->routeIs($pola) ? 'active' : '' }}">{{ $label }}</a>
                @endforeach

                {{-- About Us (dropdown) --}}
                <div class="nav-dd">
                    <a href="{{ route('about') }}" class="dd-toggle {{ request()->routeIs('about', 'pelatih.*') ? 'active' : '' }}">Tentang Kami <i class="bi bi-caret-down-fill"></i></a>
                    <div class="dd-panel">
                        @foreach ($aboutItems as [$label, $url])
                            <a href="{{ $url }}">{{ $label }}</a>
                        @endforeach
                    </div>
                </div>

                {{-- Program (1 tautan langsung tanpa dropdown) --}}
                <a href="{{ route('program.index') }}" class="{{ request()->routeIs('program.*') ? 'active' : '' }}">Program</a>

                @foreach ($menuAkhir as [$label, $rute, $pola])
                    <a href="{{ route($rute) }}" class="{{ request()->routeIs($pola) ? 'active' : '' }}">{{ $label }}</a>
                @endforeach
            </nav>

            <div class="nav-actions">
                <a href="{{ route('cek-status') }}" class="cek">Cek Status</a>
                <a href="{{ route('register') }}" class="btn-gcs sm">Daftar Sekarang <i class="bi bi-arrow-up-right"></i></a>
            </div>

            <button class="nav-toggle" type="button" data-nav-toggle aria-label="Buka menu" aria-expanded="false">
                <i class="bi bi-list"></i>
            </button>
        </div>
    </div>

    <div class="mobile-menu" data-mobile-menu>
        @foreach ($menuAwal as [$label, $rute, $pola])
            <a href="{{ route($rute) }}" class="{{ request()->routeIs($pola) ? 'active' : '' }}">{{ $label }}</a>
        @endforeach

        <div class="m-dd">
            <button type="button" class="m-dd-btn" data-m-dd>Tentang Kami <i class="bi bi-chevron-down"></i></button>
            <div class="m-dd-list">
                @foreach ($aboutItems as [$label, $url])
                    <a href="{{ $url }}">{{ $label }}</a>
                @endforeach
            </div>
        </div>

        <a href="{{ route('program.index') }}" class="{{ request()->routeIs('program.*') ? 'active' : '' }}">Program</a>

        @foreach ($menuAkhir as [$label, $rute, $pola])
            <a href="{{ route($rute) }}" class="{{ request()->routeIs($pola) ? 'active' : '' }}">{{ $label }}</a>
        @endforeach
        <a href="{{ route('cek-status') }}">Cek Status Pendaftaran</a>
        <a href="{{ route('register') }}" class="btn-gcs">Daftar Sekarang <i class="bi bi-arrow-up-right"></i></a>
    </div>
</header>
