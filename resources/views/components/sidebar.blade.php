@php
    $user = auth()->user();
    $pesanBaru = \App\Models\PesanKontak::where('sudah_dibaca', false)->count();
    $menungguBayar = \App\Models\Pembayaran::where('status', 'Menunggu Konfirmasi')->count();
    $inisial = strtoupper(mb_substr($user->name, 0, 1));
@endphp
<aside class="a-side">
    <div class="a-brand">
        <div class="chip"><img src="{{ asset('images/logo-gcs.jpg') }}" alt="Logo GCS"></div>
        <div><strong>GOLDEN COMBAT</strong><small>Panel Admin</small></div>
    </div>

    <nav class="a-nav">
        <div class="grp">Utama</div>
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2"></i> Dashboard</a>

        <div class="grp">Pendaftaran</div>
        <a href="{{ route('admin.pendaftar.index') }}" class="{{ request()->routeIs('admin.pendaftar.*') && request('tipe') !== 'free_trial' ? 'active' : '' }}"><i class="bi bi-people"></i> Data Pendaftar</a>
        <a href="{{ route('admin.pendaftar.index', ['tipe' => 'free_trial']) }}" class="{{ request()->routeIs('admin.pendaftar.index') && request('tipe') === 'free_trial' ? 'active' : '' }}"><i class="bi bi-stars"></i> Free Trial</a>
        <a href="{{ route('admin.pembayaran.index') }}" class="{{ request()->routeIs('admin.pembayaran.*') ? 'active' : '' }}"><i class="bi bi-wallet2"></i> Pembayaran @if ($menungguBayar)<span class="count">{{ $menungguBayar }}</span>@endif</a>

        <div class="grp">Konten Website</div>
        <a href="{{ route('admin.program.index') }}" class="{{ request()->routeIs('admin.program.*') ? 'active' : '' }}"><i class="bi bi-grid-1x2"></i> Program</a>
        <a href="{{ route('admin.pelatih.index') }}" class="{{ request()->routeIs('admin.pelatih.*') ? 'active' : '' }}"><i class="bi bi-person-badge"></i> Profil Pelatih</a>
        <a href="{{ route('admin.pesan.index') }}" class="{{ request()->routeIs('admin.pesan.*') ? 'active' : '' }}"><i class="bi bi-envelope"></i> Pesan Kontak @if ($pesanBaru)<span class="count">{{ $pesanBaru }}</span>@endif</a>

        @if ($user->isAdmin())
            <div class="grp">Pengaturan (Admin)</div>
            <a href="{{ route('admin.paket.index') }}" class="{{ request()->routeIs('admin.paket.*') ? 'active' : '' }}"><i class="bi bi-tags"></i> Paket &amp; Harga</a>
            <a href="{{ route('admin.jadwal.index') }}" class="{{ request()->routeIs('admin.jadwal.*') ? 'active' : '' }}"><i class="bi bi-calendar-week"></i> Jadwal Latihan</a>
            <a href="{{ route('admin.pengaturan.pembayaran') }}" class="{{ request()->routeIs('admin.pengaturan.*') ? 'active' : '' }}"><i class="bi bi-bank"></i> Rekening &amp; Pembayaran</a>
            <a href="{{ route('admin.pengguna.index') }}" class="{{ request()->routeIs('admin.pengguna.*') ? 'active' : '' }}"><i class="bi bi-person-gear"></i> Pengguna</a>
            <a href="{{ route('admin.log.index') }}" class="{{ request()->routeIs('admin.log.*') ? 'active' : '' }}"><i class="bi bi-clock-history"></i> Riwayat Aktivitas</a>
        @endif
    </nav>

    <div class="a-user">
        <div class="av">{{ $inisial }}</div>
        <div class="flex-grow-1" style="min-width:0">
            <div class="nm text-truncate">{{ $user->name }}</div>
            <div class="rl">{{ $user->nama_role }}</div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-sm btn-outline-dark" title="Keluar" aria-label="Keluar"><i class="bi bi-box-arrow-right"></i></button>
        </form>
    </div>
</aside>
