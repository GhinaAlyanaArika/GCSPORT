{{-- Bagian bawah setiap halaman menu: tawaran Free Trial + Hubungi Kami --}}
<section class="cta-duo no-print">
    <div class="gcs-container">
        <div class="duo-grid {{ $mode === 'both' ? '' : 'single' }}">

            @if (in_array($mode, ['both', 'trial']))
                <div class="duo-card trial reveal">
                    <span class="duo-tag"><i class="bi bi-gift-fill"></i> Coba Gratis</span>
                    <h3>Coba Latihan Gratis Dulu!</h3>
                    <p>Ajak anak merasakan maksimal 3 kali pertemuan Coba Gratis (periode 1 minggu) tanpa komitmen untuk menilai kecocokan program.</p>
                    <a href="{{ route('register', ['type' => 'trial']) }}" class="btn-gcs-dark lg">Daftar Coba Gratis <i class="bi bi-arrow-up-right"></i></a>
                </div>
            @endif

            @if (in_array($mode, ['both', 'kontak']))
                <div class="duo-card kontak reveal d2">
                    <span class="duo-tag"><i class="bi bi-chat-dots-fill"></i> Hubungi Kami</span>
                    <h3>Ada Pertanyaan? Tanya Langsung.</h3>
                    <div class="duo-links">
                        <a href="{{ $kontak->whatsapp }}" target="_blank" rel="noopener"><i class="bi bi-whatsapp"></i><span>{{ $kontak->whatsapp_display }}</span></a>
                        <a href="{{ $kontak->email_gmail }}" target="_blank" rel="noopener"><i class="bi bi-envelope-fill"></i><span>{{ $kontak->email }}</span></a>
                        <a href="{{ $kontak->instagram }}" target="_blank" rel="noopener"><i class="bi bi-instagram"></i><span>{{ $kontak->instagram_handle }}</span></a>
                        <a href="{{ $kontak->maps }}" target="_blank" rel="noopener"><i class="bi bi-geo-alt-fill"></i><span>{{ $kontak->alamat }}</span></a>
                    </div>
                </div>
            @endif

        </div>
    </div>
</section>
