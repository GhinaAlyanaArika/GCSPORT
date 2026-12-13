<div class="coach-card">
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
        </div>
        <div><a href="{{ route('pelatih.show', $pelatih->slug) }}" class="btn-gcs">Lihat Profil Lengkap <i class="bi bi-arrow-up-right"></i></a></div>
    </div>
</div>
