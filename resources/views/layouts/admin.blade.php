<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Dashboard') — Admin Golden Combat Sport</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-gcs.jpg') }}">
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="{{ asset('css/admin.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="admin-body">
    @include('components.sidebar')
    <div class="a-overlay" id="aOverlay"></div>

    <div class="a-main">
        <header class="a-top">
            <div class="d-flex align-items-center">
                <button class="toggle" type="button" id="aToggle" aria-label="Buka menu"><i class="bi bi-list"></i></button>
                <h1>@yield('heading', 'Dashboard')</h1>
            </div>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('home') }}" target="_blank" class="btn btn-sm btn-outline-dark d-none d-sm-inline-flex align-items-center gap-1"><i class="bi bi-box-arrow-up-right"></i> Lihat Website</a>
            </div>
        </header>

        <div class="a-body">
            @if (session('success'))<x-alert type="success">{{ session('success') }}</x-alert>@endif
            @if (session('error'))<x-alert type="danger">{{ session('error') }}</x-alert>@endif
            @if ($errors->any())
                <x-alert type="danger">Terdapat {{ $errors->count() }} isian yang perlu diperbaiki.</x-alert>
            @endif

            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script>
    <script>
        (function () {
            var side = document.querySelector('.a-side');
            var ov = document.getElementById('aOverlay');
            var tg = document.getElementById('aToggle');
            function toggle() { side.classList.toggle('open'); ov.classList.toggle('show'); }
            if (tg) { tg.addEventListener('click', toggle); }
            if (ov) { ov.addEventListener('click', toggle); }

            // DataTables bahasa Indonesia untuk semua tabel dengan class .datatable
            document.querySelectorAll('table.datatable').forEach(function (el) {
                new DataTable(el, {
                    pageLength: 10,
                    language: {
                        search: 'Cari:',
                        lengthMenu: 'Tampilkan _MENU_ data',
                        info: 'Menampilkan _START_–_END_ dari _TOTAL_ data',
                        infoEmpty: 'Tidak ada data',
                        infoFiltered: '(disaring dari _MAX_ data)',
                        zeroRecords: 'Data tidak ditemukan',
                        emptyTable: 'Belum ada data',
                        paginate: { first: '«', last: '»', next: '›', previous: '‹' }
                    },
                    columnDefs: [{ targets: 'no-sort', orderable: false, searchable: false }]
                });
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>
