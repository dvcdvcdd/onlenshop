<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Autentikasi - OnlineShop')</title>

    <link rel="stylesheet" href="{{ asset('assets/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/bootstrap-icons/bootstrap-icons.min.css') }}">
</head>
<body class="bg-light d-flex align-items-center min-vh-100 py-4">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-11 col-sm-8 col-md-6 col-lg-4">

                <!-- Card Putih Bersih & Profesional -->
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-body p-4 p-sm-5">

                        <!-- Nama Aplikasi di Dalam Card -->
                        <div class="text-center mb-4">
                            <h4 class="fw-bold text-primary mb-1">OnlineShop</h4>
                            <p class="text-secondary small mb-0">@yield('subtitle')</p>
                        </div>

                        @yield('content')

                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="{{ asset('assets/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
