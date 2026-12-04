<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>@yield('title', 'HW Kertas - Pemesanan & Pemotongan Kertas Custom')</title>

    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets-admin/img/favicon/favicon-32x32.png') }}">
    <link type="text/css" href="{{ asset('assets-admin/css/volt.css') }}" rel="stylesheet">

    <style>
        body { background: #f2f5fa; }
        .katalog-card { transition: transform .18s ease, box-shadow .18s ease; height: 100%; }
        .katalog-card:hover { transform: translateY(-4px); box-shadow: 0 1rem 2rem rgba(23, 36, 61, .12) !important; }
        .katalog-img { height: 210px; width: 100%; object-fit: cover; background: #e9eef5; }
        .hero-kertas { background: linear-gradient(120deg, #1f2937 0%, #374151 55%, #4b5563 100%); color: #fff; border-radius: 1rem; }
        .navbar-brand-custom { font-weight: 800; letter-spacing: .4px; }
        .footer-katalog { background: #fff; border-top: 1px solid #e5e7eb; }
        ::selection { background: #fde68a; color: #111827; }
        ::-moz-selection { background: #fde68a; color: #111827; }
    </style>
    @stack('styles')
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-gray-800 shadow-sm">
        <div class="container">
            <a class="navbar-brand navbar-brand-custom" href="{{ route('katalog') }}">
                HW Kertas
                <span class="d-none d-md-inline small fw-normal text-gray-400 ms-2">Pemesanan &amp; Pemotongan Custom</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarKatalog"
                aria-controls="navbarKatalog" aria-expanded="false" aria-label="Buka navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarKatalog">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('katalog*') ? 'active' : '' }}" href="{{ route('katalog') }}">Katalog Kertas</a>
                    </li>

                    @auth
                        @if (auth()->user()->isPelanggan())
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('pelanggan.pesanan.*') ? 'active' : '' }}"
                                    href="{{ route('pelanggan.pesanan.index') }}">Pesanan Saya</a>
                            </li>
                        @endif
                        @if (auth()->user()->isPengelola())
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('pengelola.pesanan.index') }}">Panel Pengelola</a>
                            </li>
                        @endif
                        <li class="nav-item dropdown ms-lg-3">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                {{ auth()->user()->nama }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <span class="dropdown-item-text small text-muted">
                                        {{ auth()->user()->email }}
                                        @if (auth()->user()->boleh_teken)
                                            <span class="badge bg-success ms-1">Bisa Teken</span>
                                        @endif
                                    </span>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('auth.logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">Keluar</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item ms-lg-2">
                            <a class="nav-link" href="{{ route('login') }}">Masuk</a>
                        </li>
                        <li class="nav-item ms-lg-2">
                            <a class="btn btn-primary btn-sm text-white" href="{{ route('register') }}">Daftar</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <main class="py-4">
        <div class="container">
            @include('partials.alert')
            @yield('content')
        </div>
    </main>

    <footer class="footer-katalog py-4 mt-5">
        <div class="container d-flex flex-column flex-md-row justify-content-between small text-muted">
            <span>&copy; {{ date('Y') }} HW Kertas. Sistem Pemesanan &amp; Pemotongan Kertas Custom.</span>
            <span>Plano standar 100 &times; 65 cm</span>
        </div>
    </footer>

    @include('layouts.admin.js')
    @stack('scripts')
</body>

</html>
