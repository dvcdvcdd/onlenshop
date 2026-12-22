@extends('layouts.auth')

@section('title', 'Login - OnlineShop')
@section('subtitle', 'Masuk ke akun Anda untuk melanjutkan')

@section('content')
    @if ($errors->any())
        <div class="alert alert-danger py-2 small">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('login') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label small fw-semibold">Email</label>
            <input type="email" id="email" name="email" class="form-control" placeholder="nama@email.com" value="{{ old('email') }}" required autofocus>
        </div>

        <div class="mb-4">
            <label for="password" class="form-label small fw-semibold">Password</label>
            <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan password" required>
        </div>

        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
            Masuk
        </button>
    </form>

    <div class="text-center mt-4 small text-secondary">
        Belum punya akun? <a href="{{ route('register') }}" class="text-primary fw-semibold text-decoration-none">Daftar</a>
    </div>
@endsection
