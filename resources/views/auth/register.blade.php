@extends('layouts.auth.app')

@section('content')
    <div class="bg-white shadow border-0 rounded border-light p-4 p-lg-5 w-100 fmxw-500">
        <div class="text-center mb-4">
            <h1 class="h3 mb-2">Daftar Akun Pelanggan</h1>
            <p class="text-gray-600 mb-0">Buat akun untuk memesan potongan kertas custom.</p>
        </div>

        @include('partials.alert')

        <form method="POST" action="{{ route('auth.register') }}" class="mt-4">
            @csrf
            <div class="form-group mb-3">
                <label for="nama">Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" id="nama" value="{{ old('nama') }}" required autofocus>
            </div>

            <div class="form-group mb-3">
                <label for="email">Email</label>
                <input type="email" name="email" class="form-control" id="email" value="{{ old('email') }}" required>
            </div>

            <div class="form-group mb-3">
                <label for="no_wa">Nomor WhatsApp</label>
                <input type="text" name="no_wa" class="form-control" id="no_wa" value="{{ old('no_wa') }}"
                    placeholder="628xxxxxxxxxx" required>
                <small class="text-gray-600">Gunakan format 62 tanpa tanda + atau spasi.</small>
            </div>

            <div class="form-group mb-3">
                <label for="password">Password</label>
                <input type="password" name="password" class="form-control" id="password" required>
                <small class="text-gray-600">Minimal 8 karakter.</small>
            </div>

            <div class="form-group mb-4">
                <label for="password_confirmation">Ulangi Password</label>
                <input type="password" name="password_confirmation" class="form-control" id="password_confirmation" required>
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-gray-800">Daftar</button>
            </div>
        </form>

        <div class="d-flex justify-content-center align-items-center mt-4">
            <span class="fw-normal">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="fw-bold">Masuk</a>
            </span>
        </div>
    </div>
@endsection
