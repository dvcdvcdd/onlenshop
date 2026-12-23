<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Beranda') - TokoKito</title>
    <link rel="stylesheet" href="{{ asset('assets/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/fontawesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/style.css') }}">
</head>
<body class="d-flex flex-column min-vh-100 bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a href="{{ route('home') }}" class="navbar-brand fw-bold">
                <i class="fa-solid fa-store"></i> TokoKito
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
                    </li>
                    @auth
                        <li class="nav-item">
                            <a href="" class="nav-link {{ request()->routeIs('orders.*') ? 'active' : '' }}">Riwayat Pesanan</a>

                        </li>
                        @if (auth()->user()->isAdmin())
                        <li class="nav-item">
                            <a href="{{ route('admin.dashboard') }}" class="nav-link">Panel Admin</a>
                        </li>

                        @endif
                    @endauth
                </ul>

                <div class="d-flex flex-wrap gap-2 align-items-center">
                    <a href="{{ ('cart.index') }}" class="btn btn-outline-light btn-sm">
                        <i class="fa-solid fa-cart-shopping"></i>Keranjang
                        <span class="badge bg-warning text-dark">{{ $cartCount }}</span>
                    </a>
                    @auth
                        <span class="text-white small">Halo, {{ auth()->user()->name }}</span>
                        <form action="{{ route('logout') }}" method="post">
                            @csrf
                            <button class="btn btn-outline-light btn-sm" type="submit">Logout</button>
                        </form>
                        @else
                        <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">Login</a>
                        <a href="{{ route('register') }}" class="btn btn-light btn-sm">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <footer class="bg-white border-top py-3 text-center text-muted small">
        &copy; {{ date('Y') }} TokoKito &mdash;
    </footer>

    <script src="{{ asset('assets/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    @stack('scripts')
</body>
</html>
