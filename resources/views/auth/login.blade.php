@extends('layouts.auth.app')

@section('content')
    <div class="bg-white shadow border-0 rounded border-light p-4 p-lg-5 w-100 fmxw-500">
        <div class="text-center mb-4">
            <h1 class="h3 mb-2">Masuk ke HW Kertas</h1>
            <p class="text-gray-600 mb-0">Kelola pesanan dan pemotongan kertas custom Anda.</p>
        </div>

        @include('partials.alert')

        <form method="POST" action="{{ route('auth.login') }}" class="mt-4">
            @csrf
            <div class="form-group mb-4">
                <label for="email">Email</label>
                <input type="email" name="email" class="form-control" placeholder="nama@email.com" id="email"
                    value="{{ old('email') }}" autocomplete="email" required autofocus>
            </div>

            <div class="form-group mb-4">
                <label for="password">Password</label>
                <input type="password" name="password" placeholder="Password" class="form-control" id="password"
                    autocomplete="current-password" required>
            </div>

            <div class="d-flex justify-content-between align-items-top mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" value="1" id="remember">
                    <label class="form-check-label mb-0" for="remember">Ingat saya</label>
                </div>
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-gray-800">Masuk</button>
            </div>
        </form>

        <div class="d-flex justify-content-center align-items-center mt-4">
            <span class="fw-normal">
                Belum punya akun?
                <a href="{{ route('register') }}" class="fw-bold">Daftar sekarang</a>
            </span>
        </div>

        <div class="mt-4 pt-3 border-top small text-muted">
            <div class="fw-bold mb-1">Akun demo:</div>
            <div>Pengelola: admin@tokokertas.test / password</div>
            <div>Pelanggan: budi@pelanggan.test / password</div>
            <div>Pelanggan teken: percetakan.maju@pelanggan.test / password</div>
        </div>
    </div>
@endsection
