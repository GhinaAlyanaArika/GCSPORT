@php
    $programFooter = \App\Models\Program::urut()->get();
@endphp
<footer class="gcs-footer">
    <div class="gcs-container">
        <div class="row g-4">
            <div class="col-lg-4">
                <a href="{{ route('home') }}" class="foot-logo" aria-label="Golden Combat Sport"><img src="{{ asset('images/logo-gcs.png') }}" alt="Logo Golden Combat Sport"></a>
                <p class="about">Sekolah motorik &amp; bela diri. Membangun karakter, kekuatan, dan keberanian sejak dini.</p>
                <div class="social">
                    <a href="{{ $kontak->instagram }}" target="_blank" rel="noopener" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                    <a href="{{ $kontak->whatsapp }}" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                    <a href="{{ $kontak->email_gmail }}" target="_blank" rel="noopener" aria-label="Email"><i class="bi bi-envelope"></i></a>
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <h5>Jelajahi</h5>
                <ul>
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li><a href="{{ route('about') }}">Tentang Kami</a></li>
                    <li><a href="{{ route('program.index') }}">Program</a></li>
                    <li><a href="{{ route('free-trial') }}">Coba Gratis</a></li>
                    <li><a href="{{ route('contact') }}">Kontak</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-3">
                <h5>Hubungi Kami</h5>
                <ul>
                    <li class="contact-line"><i class="bi bi-geo-alt"></i><a href="{{ $kontak->maps }}" target="_blank" rel="noopener">{{ $kontak->alamat }}</a></li>
                    <li class="contact-line"><i class="bi bi-whatsapp"></i><a href="{{ $kontak->whatsapp }}" target="_blank" rel="noopener">{{ $kontak->whatsapp_display }}</a></li>
                    <li class="contact-line"><i class="bi bi-envelope"></i><a href="{{ $kontak->email_gmail }}" target="_blank" rel="noopener">{{ $kontak->email }}</a></li>
                    <li class="contact-line"><i class="bi bi-instagram"></i><a href="{{ $kontak->instagram }}" target="_blank" rel="noopener">{{ $kontak->instagram_handle }}</a></li>
                </ul>
            </div>
            <div class="col-lg-3">
                <h5>Program</h5>
                <ul>
                    @forelse ($programFooter->filter(fn ($p) => $p->isAktif()) as $p)
                        <li><a href="{{ route('program.show', $p->slug) }}#detail">{{ $p->nama }}</a></li>
                    @empty
                        <li><a href="{{ route('program.index') }}">Pencak Silat</a></li>
                    @endforelse
                    <li><a href="{{ route('free-trial') }}">Coba Gratis</a></li>
                    <li><a href="{{ route('cek-status') }}">Cek Status Pendaftaran</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <span>&copy; {{ date('Y') }} Golden Combat Sports. Hak cipta dilindungi.</span>
            <span>Sekolah Motorik &amp; Bela Diri Anak · Jakarta Selatan · <a href="{{ route('login') }}" style="font-size:.76rem;color:#8b8f87">Login Admin</a></span>
        </div>
    </div>
</footer>
