<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Jadwal KRL Commuter Line') | KRL Info Board</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    @include('layouts._style')
    @stack('styles')
    <link rel="stylesheet" href="{{ asset('fix-admin.css') }}">
    <link rel="stylesheet" href="{{ asset('public-interactive.css?v=7') }}">
    <link rel="icon" type="image/png" href="{{ asset('favicon-krl.png?v=2') }}">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-krl sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">
            <i class="bi bi-train-front-fill text-sage me-1"></i> KRL <span class="text-sage">Info Board</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Jadwal</a></li>
                @if(request()->is('admin*'))
@auth
                @if(request()->is('admin*'))                     <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}" href="{{ route('admin.jadwals.index') }}">Dashboard Admin</a></li> @endif
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button class="btn btn-sm btn-outline-sage" type="submit"><i class="bi bi-box-arrow-right"></i> Logout ({{ auth()->user()->username }})</button>
                        </form>
                    </li>
                @else
                @if(request()->is('admin*'))                     <li class="nav-item"><a class="btn btn-sm btn-sage" href="{{ route('login') }}"><i class="bi bi-person-lock"></i> Login Admin</a></li> @endif
                @endauth
@endif
            </ul>
        </div>
    </div>
</nav>

<main class="py-4">
    <div class="container">
        @if (session('success'))
            <div class="alert alert-krl alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill text-sage me-1"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @yield('content')
    </div>
</main>

<footer class="footer-krl py-3 mt-4">
    <div class="container text-center small">
        <div>Dibuat oleh: <strong class="text-sage">Raffa Fauzan Akbar (251011700985) - 03SIFM03</strong></div>
        <div class="text-soft">Rekayasa Web &bull; Universitas Pamulang &bull; UAS Sistem Informasi Jadwal KRL Commuter Line</div>
    </div>
</footer>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
@stack('scripts')
    <script src="{{ asset('public-interactive.js?v=11') }}"></script>
    <script src="{{ asset('fix-krl-images.js?v=5') }}"></script>
</body>
</html>







