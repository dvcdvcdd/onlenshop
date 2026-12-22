@extends('layouts.auth')

@section('title', 'Daftar Akun - OnlineShop')
@section('subtitle', 'Buat akun baru dalam hitungan detik')

@section('content')
    @if ($errors->any())
        <div class="alert alert-danger py-2 small">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('register') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label small fw-semibold">Nama Lengkap</label>
            <input type="text" id="name" name="name" class="form-control" placeholder="Nama lengkap Anda" value="{{ old('name') }}" required autofocus>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label small fw-semibold">Email</label>
            <input type="email" id="email" name="email" class="form-control" placeholder="nama@email.com" value="{{ old('email') }}" required>
        </div>

        <div class="mb-4">
            <label for="password" class="form-label small fw-semibold">Password</label>
            <input type="password" id="password" name="password" class="form-control" placeholder="Minimal 8 karakter" required>
        </div>

        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
            Daftar Akun
        </button>
    </form>

    <div class="text-center mt-4 small text-secondary">
        Sudah punya akun? <a href="{{ route('login') }}" class="text-primary fw-semibold text-decoration-none">Masuk</a>
    </div>
@endsection
