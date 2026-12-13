@php($unggulan = $paket->is_unggulan)
<div class="price-card {{ $unggulan ? 'hot' : '' }}">
    @if ($unggulan)<span class="tag">Paling Diminati</span>@endif
    <h3>{{ $paket->nama }}</h3>
    <div class="freq">{{ $paket->deskripsi }}</div>
    <div class="price">{{ \App\Helpers\Gcs::rupiah($paket->harga) }} <small>/ bulan</small></div>
    <ul>
        <li><i class="bi bi-check-circle-fill"></i> {{ $paket->frekuensi ?: $paket->deskripsi }}</li>
        <li><i class="bi bi-check-circle-fill"></i> Dilatih pelatih berpengalaman</li>
        <li><i class="bi bi-check-circle-fill"></i> Invoice &amp; status pendaftaran online</li>
    </ul>
    <a href="{{ route('register', array_filter(['paket' => $paket->kode, 'program' => $programSlug ?? null])) }}" class="{{ $unggulan ? 'btn-gcs' : 'btn-gcs-dark' }}">Join Member <i class="bi bi-arrow-up-right"></i></a>
</div>
