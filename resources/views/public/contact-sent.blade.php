@extends('layouts.app')

@section('title', 'Pesan Disiapkan')
@section('cta_mode', 'none')

@section('content')
<section class="section">
    <div class="gcs-container" style="max-width:640px">
        <div class="card-gcs yellow text-center">
            <div style="font-size:3rem"><i class="bi bi-check-circle-fill"></i></div>
            <h1 class="section-title mt-2" style="font-size:2rem">Pesan Anda Sudah Disiapkan</h1>
            <p class="muted mt-3">Pesan tersimpan di sistem kami. Agar lebih cepat dibalas, tekan <strong>Kirim di WhatsApp</strong> lalu tekan tombol kirim di aplikasi WhatsApp. Setelah itu, tunggu admin membalas.</p>
            <div class="d-flex flex-wrap gap-2 justify-content-center mt-4">
                <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn-gcs lg"><i class="bi bi-whatsapp"></i> Kirim di WhatsApp</a>
                <a href="{{ route('home') }}" class="btn-gcs-light lg">Kembali ke Beranda</a>
            </div>
        </div>
    </div>
</section>
@endsection
