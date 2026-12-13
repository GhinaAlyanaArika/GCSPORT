<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Beranda') | Golden Combat Sport</title>
    <meta name="description" content="@yield('description', 'Golden Combat Sport — sekolah motorik & bela diri anak usia 6–15 tahun di Jakarta Selatan. Bangun keberanian, disiplin, dan percaya diri.')">
    <meta property="og:title" content="@yield('title', 'Beranda') | Golden Combat Sport">
    <meta property="og:type" content="website">
    <meta property="og:image" content="{{ asset('images/logo-gcs.jpg') }}">
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-gcs.jpg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/gcs.css') }}" rel="stylesheet">
    <script>document.documentElement.className += ' js';</script>
    @stack('styles')
</head>
<body class="gcs-body">

    @include('components.navbar')

    <main>
        @yield('content')
    </main>

    @php($ctaMode = trim($__env->yieldContent('cta_mode', 'both')))
    @if ($ctaMode !== 'none')
        @include('public.partials.cta-bawah', ['mode' => $ctaMode])
    @endif

    @include('components.footer')

    <a class="wa-float no-print" href="{{ $kontak->whatsapp }}" target="_blank" rel="noopener" aria-label="Chat WhatsApp admin">
        <i class="bi bi-whatsapp"></i>
    </a>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>
