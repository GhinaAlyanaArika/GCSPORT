@extends('layouts.app')

@section('title', 'Kontak')
@section('cta_mode', 'none')

@section('content')
{{-- ============ BANNER ============ --}}
<section class="contact-hero">
    <div class="ch-bg" aria-hidden="true"><img src="{{ asset('images/program-silat.jpg') }}" alt=""></div>
    <div class="gcs-container">
        <h1 class="reveal">Kontak</h1>
        <p class="reveal d2">Punya pertanyaan atau siap mulai berlatih? Hubungi tim kami, kami siap membantu Anda di setiap langkah.</p>
    </div>
</section>

{{-- ============ KIRIM PESAN & HUBUNGI KAMI (SEBELAHAN) ============ --}}
<section class="section">
    <div class="gcs-container">
        <div class="row g-4 align-items-stretch">
            <div class="col-lg-7 reveal">
                <div class="form-shell h-100">
                    <h2 style="font-size:1.9rem" class="mb-1">Kirim Pesan</h2>
                    <p class="muted mb-4" style="font-size:.92rem">Tulis pesan di bawah ini dan tim kami akan segera membalasnya.</p>

                    <form method="POST" action="{{ route('contact.store') }}" class="gcs-form" novalidate>
                        @csrf
                        <div class="row">
                            <div class="col-md-6"><x-form-input name="nama" label="Nama Lengkap" :required="true" placeholder="Nama lengkap Anda" /></div>
                            <div class="col-md-6"><x-form-input name="email" type="email" label="Email" :required="true" placeholder="Alamat email Anda" /></div>
                        </div>
                        <x-form-input name="whatsapp" label="Nomor WhatsApp/Telepon" :required="true" placeholder="Nomor WhatsApp / telepon Anda" inputmode="tel" />
                        <x-form-input name="subjek" label="Subjek" :required="true" placeholder="Subjek pesan Anda" />
                        <div class="mb-3">
                            <label for="pesan" class="form-label">Isi Pesan <span class="req">*</span></label>
                            <textarea name="pesan" id="pesan" rows="4" class="form-control @error('pesan') is-invalid @enderror" placeholder="Tulis pesan Anda di sini">{{ old('pesan') }}</textarea>
                            @error('pesan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <button type="submit" class="btn-gcs">Kirim Pesan <i class="bi bi-arrow-up-right"></i></button>
                    </form>
                </div>
            </div>

            <div class="col-lg-5 reveal d1">
                <div class="ct-card h-100 d-flex flex-column">
                    <h2 class="section-title" style="font-size:1.9rem">Hubungi Kami</h2>
                    <p class="muted mt-2 mb-4" style="font-size:.92rem">Hubungi kami langsung untuk pertanyaan pendaftaran, jadwal latihan, atau konsultasi program anak.</p>

                    <div class="ct-info mb-4">
                        <a href="{{ $kontak->maps }}" target="_blank" rel="noopener" class="ct-row">
                            <span class="ct-ic"><i class="bi bi-geo-alt-fill"></i></span>
                            <div><h5>Lokasi Latihan</h5><p>{{ $kontak->alamat }}</p></div>
                        </a>
                        <a href="{{ $kontak->whatsapp }}" target="_blank" rel="noopener" class="ct-row">
                            <span class="ct-ic"><i class="bi bi-whatsapp"></i></span>
                            <div><h5>WhatsApp</h5><p>{{ $kontak->whatsapp_display }}</p></div>
                        </a>
                        <a href="{{ $kontak->email_gmail }}" target="_blank" rel="noopener" class="ct-row">
                            <span class="ct-ic"><i class="bi bi-envelope-fill"></i></span>
                            <div><h5>Email</h5><p style="word-break:break-all">{{ $kontak->email }}</p></div>
                        </a>
                        <a href="{{ $kontak->instagram }}" target="_blank" rel="noopener" class="ct-row">
                            <span class="ct-ic"><i class="bi bi-instagram"></i></span>
                            <div><h5>Instagram</h5><p>{{ $kontak->instagram_handle }}</p></div>
                        </a>
                    </div>

                    <div class="mt-auto">
                        <a href="{{ $kontak->whatsapp }}" target="_blank" rel="noopener" class="btn-gcs-dark w-100"><i class="bi bi-whatsapp"></i> Chat WhatsApp Sekarang</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============ PETA (lokasi tidak berubah) ============ --}}
<section class="ct-map reveal">
    <iframe src="{{ $kontak->maps_embed }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Lokasi Golden Combat Sport"></iframe>
</section>
@endsection