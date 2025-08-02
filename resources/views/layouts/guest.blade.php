<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'KrekahSmart') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased" style="background-color: #C4E6E8;">
        <div class="min-h-screen d-flex flex-column justify-content-center align-items-center py-4"> {{-- Mengganti Tailwind classes --}}
            <div class="mb-4"> {{-- Margin bottom untuk logo --}}
                <a href="/">
                    {{-- Ini adalah Blade component logo Breeze. Bisa diganti dengan img src="URL_LOGO_ANDA" --}}
                    {{-- Untuk saat ini, kita biarkan saja atau ganti dengan teks "KrekahSmart" jika tidak ada logo --}}
                    {{-- <x-application-logo class="w-20 h-20 fill-current text-gray-500" /> --}}
                    <h1 class="text-secondary fw-bold">KrekahSmart</h1> {{-- Contoh pengganti logo --}}
                </a>
            </div>

            {{-- Ini adalah kontainer utama untuk form Login/Register --}}
            <div class="card" style="width: 100%; max-width: 400px;"> {{-- Card style --}}
                {{ $slot }}
            </div>
        </div>
        @stack('scripts')
    </body>
</html>