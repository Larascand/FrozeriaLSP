<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Frozeria</title>

    {{-- Asset utama untuk semua halaman layout ini --}}
    {{-- Bootstrap 5 CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    
    {{-- SweetAlert2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- Custom CSS --}}
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    @stack('css')
</head>
<body>
    {{-- Navbar navigasi utama aplikasi --}}
    <nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm sticky-top main-navbar">
        <div class="container-fluid">
            {{-- Logo --}}
            <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">
                <i class="bi bi-snowflake me-2" style="color: #0099ff;"></i>
                <span style="color: #0099ff;">Frozeria</span>
            </a>

            {{-- Toggler untuk mobile --}}
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            {{-- Navbar items --}}
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('dashboard') }}">
                            <i class="bi bi-house-fill me-1"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('categories.index') }}">
                            <i class="bi bi-tag me-1"></i> Kategori
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('help') }}">
                            <i class="bi bi-question-circle me-1"></i> Bantuan
                        </a>
                    </li>
                    @hasSection('navbar_action')
                        <li class="nav-item mt-2 d-lg-none">
                            @yield('navbar_action')
                        </li>
                    @endif
                </ul>
            </div>

            @hasSection('navbar_action')
                <div class="navbar-action d-none d-lg-flex">
                    @yield('navbar_action')
                </div>
            @endif
        </div>
    </nav>

    {{-- Area konten dinamis dari halaman turunan --}}
    <div class="container-fluid py-4">
        {{-- Pesan sukses atau gagal dari session --}}
        @if ($message = Session::get('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>
                <strong>Berhasil!</strong> {{ $message }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if ($message = Session::get('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-x-circle me-2"></i>
                <strong>Gagal!</strong> {{ $message }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Isi halaman yang diisi oleh masing-masing view --}}
        @yield('content')
    </div>

    {{-- Footer global untuk seluruh halaman --}}
    <footer class="bg-light py-4 mt-5 border-top text-muted text-center">
        <div class="container">
            <small>&copy; 2024 Frozeria. Sistem Stok Opname Frozen Food. All rights reserved.</small>
        </div>
    </footer>

    {{-- Script utama Bootstrap dan JS custom --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Custom JS --}}
    <script src="{{ asset('js/script.js') }}"></script>

    @stack('js')
</body>
</html>
