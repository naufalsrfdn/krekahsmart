<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'KrekahSmart') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>
    <div id="app">
        <nav class="navbar navbar-expand-lg navbar-dark bg-sidebar-header-color">
            <div class="container-fluid">
                <button class="navbar-toggler d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarOffcanvas" aria-controls="sidebarOffcanvas" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <a class="navbar-brand text-white fw-bold"
                href="{{ Auth::check() && Auth::user()->isAdmin() ? route('admin.dashboard') : (Auth::check() ? route('user.dashboard') : url('/')) }}">KrekahSmart</a>
                
                <div class="d-none d-lg-block">
                    <ul class="navbar-nav">
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle text-white" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profile</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <a class="dropdown-item" href="{{ route('logout') }}"
                                           onclick="event.preventDefault(); this.closest('form').submit();">
                                            Log Out
                                        </a>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </div>

                <div class="d-lg-none" style="width: 2rem;"></div>

            </div>
        </nav>

        <div class="d-flex" id="wrapper">
            <div class="sidebar bg-sidebar-header-color p-3 d-none d-lg-block" style="width: 280px; min-height: calc(100vh - 56px);">
                <h5 class="text-white mb-3">KrekahSmart Menu</h5>
                <ul class="list-unstyled ps-0">

{{-- Admin Section --}}
@if (Auth::user()->isAdmin())
<li class="mb-1">
    <button class="btn btn-toggle d-inline-flex align-items-center rounded border-0 collapsed text-white" data-bs-toggle="collapse" data-bs-target="#admin-collapse" aria-expanded="true">
        <i class="bi bi-person-fill-gear me-2"></i> Admin Menu
    </button>
    <div class="collapse show" id="admin-collapse">
        <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 small">
            <li><a href="{{ route('admin.dashboard') }}" class="link-light d-inline-flex text-decoration-none rounded px-3 py-2"><i class="bi bi-speedometer me-2"></i> Dashboard</a></li>
            <li><a href="{{ route('admin.keluarga.index') }}" class="link-light d-inline-flex text-decoration-none rounded px-3 py-2"><i class="bi bi-people-fill me-2"></i> Manajemen Keluarga</a></li>
            <li><a href="{{ route('admin.warga.index') }}" class="link-light d-inline-flex text-decoration-none rounded px-3 py-2"><i class="bi bi-person-lines-fill me-2"></i> Manajemen Warga</a></li>
            <li><a href="{{ route('admin.kelompok.index') }}" class="link-light d-inline-flex text-decoration-none rounded px-3 py-2"><i class="bi bi-diagram-3-fill me-2"></i> Manajemen Kelompok</a></li>
            <li><a href="{{ route('admin.export.index') }}" class="link-light d-inline-flex text-decoration-none rounded px-3 py-2"><i class="bi bi-download me-2"></i> Unduh Data</a></li>
        </ul>
    </div>
</li>
@endif

                    {{-- User-Specific Menus --}}
                    @if (Auth::user()->isUser())
                    <li class="mb-1">
                        <button class="btn btn-toggle d-inline-flex align-items-center rounded border-0 collapsed text-white" data-bs-toggle="collapse" data-bs-target="#user-keluarga-collapse" aria-expanded="true">
                            <i class="bi bi-house-fill me-2"></i> Keluarga Saya
                        </button>
                        <div class="collapse show" id="user-keluarga-collapse">
                            <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 small">
                                <li><a href="{{ route('user.dashboard') }}" class="link-light d-inline-flex text-decoration-none rounded px-3 py-2"><i class="bi bi-speedometer me-2"></i> Dashboard</a></li> {{-- Ubah ke dashboard user --}}
                                <li><a href="{{ route('user.keluarga.show') }}" class="link-light d-inline-flex text-decoration-none rounded px-3 py-2"><i class="bi bi-info-circle-fill me-2"></i> Detail & Manajemen Keluarga</a></li> {{-- Ini ganti Detail & Ubah --}}
                            </ul>
                        </div>
                    </li>
                    @endif

                    {{-- Common Menu for all (Profile & Logout) --}}
                    <li class="mb-1">
                        <button class="btn btn-toggle d-inline-flex align-items-center rounded border-0 collapsed text-white" data-bs-toggle="collapse" data-bs-target="#common-account-collapse" aria-expanded="true">
                            <i class="bi bi-person-fill me-2"></i> Akun
                        </button>
                        <div class="collapse show" id="common-account-collapse">
                            <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 small">
                                <li><a href="{{ route('profile.edit') }}" class="link-light d-inline-flex text-decoration-none rounded px-3 py-2"><i class="bi bi-person-circle me-2"></i> Profile</a></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <a class="link-light d-inline-flex text-decoration-none rounded px-3 py-2" href="{{ route('logout') }}"
                                           onclick="event.preventDefault(); this.closest('form').submit();">
                                            <i class="bi bi-box-arrow-right me-2"></i> Log Out
                                        </a>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </li>
                </ul>
            </div>

            <div class="offcanvas offcanvas-start text-bg-dark" tabindex="-1" id="sidebarOffcanvas" aria-labelledby="sidebarOffcanvasLabel" style="background-color: #49AC9A !important;">
                <div class="offcanvas-header">
                    <h5 class="offcanvas-title text-white" id="sidebarOffcanvasLabel">KrekahSmart Menu</h5>
                    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                </div>
                <div class="offcanvas-body p-0">
                    <ul class="list-unstyled ps-0">

{{-- Admin Section (Mobile) --}}
@if (Auth::user()->isAdmin())
<li class="mb-1">
    <button class="btn btn-toggle d-inline-flex align-items-center rounded border-0 collapsed text-white" data-bs-toggle="collapse" data-bs-target="#admin-collapse-mobile" aria-expanded="true">
        <i class="bi bi-person-fill-gear me-2"></i> Admin Menu
    </button>
    <div class="collapse show" id="admin-collapse-mobile">
        <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 small">
            <li><a href="{{ route('admin.dashboard') }}" class="link-light d-inline-flex text-decoration-none rounded px-3 py-2"><i class="bi bi-speedometer me-2"></i> Dashboard</a></li>
            <li><a href="{{ route('admin.keluarga.index') }}" class="link-light d-inline-flex text-decoration-none rounded px-3 py-2"><i class="bi bi-people-fill me-2"></i> Manajemen Keluarga</a></li>
            <li><a href="{{ route('admin.warga.index') }}" class="link-light d-inline-flex text-decoration-none rounded px-3 py-2"><i class="bi bi-person-lines-fill me-2"></i> Manajemen Warga</a></li>
            <li><a href="{{ route('admin.kelompok.index') }}" class="link-light d-inline-flex text-decoration-none rounded px-3 py-2"><i class="bi bi-diagram-3-fill me-2"></i> Manajemen Kelompok</a></li>
            <li><a href="{{ route('admin.export.index') }}" class="link-light d-inline-flex text-decoration-none rounded px-3 py-2"><i class="bi bi-download me-2"></i> Unduh Data</a></li>
        </ul>
    </div>
</li>
@endif
                        {{-- User-Specific Menus (Mobile) --}}
                        @if (Auth::user()->isUser())
                        <li class="mb-1">
                            <button class="btn btn-toggle d-inline-flex align-items-center rounded border-0 collapsed text-white" data-bs-toggle="collapse" data-bs-target="#user-keluarga-collapse-mobile" aria-expanded="true">
                                <i class="bi bi-house-fill me-2"></i> Keluarga Saya
                            </button>
                            <div class="collapse show" id="user-keluarga-collapse-mobile">
                                <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 small">
                                    <li><a href="{{ route('user.dashboard') }}" class="link-light d-inline-flex text-decoration-none rounded px-3 py-2"><i class="bi bi-speedometer me-2"></i> Dashboard</a></li> {{-- Ubah ke dashboard user --}}
                                    <li><a href="{{ route('user.keluarga.show') }}" class="link-light d-inline-flex text-decoration-none rounded px-3 py-2"><i class="bi bi-info-circle-fill me-2"></i> Detail & Manajemen Keluarga</a></li> {{-- Ini ganti Detail & Ubah --}}
                                </ul>
                            </div>
                        </li>
                        @endif

                        {{-- Common Menu for all (Profile & Logout) (Mobile) --}}
                        <li class="mb-1">
                            <button class="btn btn-toggle d-inline-flex align-items-center rounded border-0 collapsed text-white" data-bs-toggle="collapse" data-bs-target="#common-account-collapse-mobile" aria-expanded="true">
                                <i class="bi bi-person-fill me-2"></i> Akun
                            </button>
                            <div class="collapse show" id="common-account-collapse-mobile">
                                <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 small">
                                    <li><a href="{{ route('profile.edit') }}" class="link-light d-inline-flex text-decoration-none rounded px-3 py-2"><i class="bi bi-person-circle me-2"></i> Profile</a></li>
                                    <li>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <a class="link-light d-inline-flex text-decoration-none rounded px-3 py-2" href="{{ route('logout') }}"
                                               onclick="event.preventDefault(); this.closest('form').submit();">
                                                <i class="bi bi-box-arrow-right me-2"></i> Log Out
                                            </a>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>

            <main class="flex-grow-1 p-3 content-area">
                {{ $slot }}
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>