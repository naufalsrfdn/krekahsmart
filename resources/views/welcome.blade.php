<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>KrekahSmart</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body class="antialiased">
    <div class="welcome-container">
        <div class="welcome-card">
            <h1 class="welcome-text mb-4" style="font-size: 2.5rem; font-weight: bold;">Selamat Datang di KrekahSmart</h1>
            <p class="welcome-text mb-5">Sistem Pendataan Warga Dusun Krekah yang cerdas dan modern.</p>

            <div class="d-flex justify-content-center gap-3">
                @if (Route::has('login'))
                    <a href="{{ route('login') }}" class="btn btn-dark btn-lg">LOGIN</a>
                @endif

                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn btn-secondary btn-lg">DAFTAR</a>
                @endif
            </div>
        </div>
    </div>
</body>
</html>