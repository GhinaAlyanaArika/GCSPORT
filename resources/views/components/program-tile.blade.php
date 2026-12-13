@props(['program', 'selected' => false])
@php($aktif = $program->isAktif())
<{{ $aktif ? 'a' : 'div' }}
    @if ($aktif) href="{{ route('program.show', $program->slug) }}#detail" aria-label="Lihat program {{ $program->nama }}" @else aria-disabled="true" title="Segera hadir" @endif
    class="program-tile {{ $aktif ? 'is-aktif' : 'is-segera is-locked' }} {{ $selected ? 'is-selected' : '' }}">
    @if ($program->foto_url)
        <img src="{{ $program->foto_url }}" alt="Program {{ $program->nama }}" loading="lazy">
    @else
        <div class="fallback"></div>
    @endif
    <div class="top">
        @if ($aktif)
            <span class="pill aktif">● Aktif</span>
        @else
            <span class="pill segera">Segera Hadir</span>
        @endif
        <span class="arrow"><i class="bi {{ $aktif ? 'bi-arrow-up-right' : 'bi-lock-fill' }}"></i></span>
    </div>
    <div class="info">
        <h3>{{ $program->nama }}</h3>
        <p>{{ $program->deskripsi_singkat }}</p>
        <div class="bar"></div>
    </div>
</{{ $aktif ? 'a' : 'div' }}>