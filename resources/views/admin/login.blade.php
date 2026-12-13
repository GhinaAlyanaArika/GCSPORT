<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Masuk Admin — Golden Combat Sport</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-gcs.jpg') }}">
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/admin.css') }}" rel="stylesheet">
</head>
<body class="admin-body">
<div class="login-wrap">
    <div class="login-card">
        <div class="logo"><img src="{{ asset('images/logo-gcs.jpg') }}" alt="Logo GCS"></div>
        <h1 class="font-display text-center" style="font-size:1.9rem">MASUK ADMIN</h1>
        <p class="text-center text-muted mb-4" style="font-size:.85rem">Masuk untuk mengelola pendaftaran dan pembayaran Golden Combat Sports.</p>

        @if (session('success'))<x-alert type="success">{{ session('success') }}</x-alert>@endif
        @if ($errors->has('email') && ! $errors->has('password'))
            <x-alert type="danger">{{ $errors->first('email') }}</x-alert>
        @endif

        <form method="POST" action="{{ route('login.process') }}" novalidate>
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label">Email Admin</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" class="form-control form-control-lg @error('email') is-invalid @enderror" placeholder="admin@gcs.test" required autofocus>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" id="password" class="form-control form-control-lg @error('password') is-invalid @enderror" placeholder="••••••••" required>
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1">
                <label class="form-check-label" for="remember" style="font-size:.84rem">Ingat saya</label>
            </div>
            <button type="submit" class="btn btn-primary btn-lg w-100">Masuk</button>
        </form>
        <hr class="my-4">
        <p class="text-center text-muted mb-0" style="font-size:.75rem">Akses hanya untuk Owner/Admin dan Karyawan Golden Combat Sports.<br><a href="{{ route('home') }}" class="text-dark">&larr; Kembali ke website</a></p>
    </div>
</div>
</body>
</html>
