@extends('layouts.pelanggan.app')

@section('title', 'Katalog Kertas Custom - HW Kertas')

@section('content')
    <div class="hero-kertas p-4 p-lg-5 mb-4">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="badge bg-primary mb-3">Pemesanan &amp; Pemotongan Kertas Custom</span>
                <h1 class="display-6 fw-bold mb-3">Potong kertas sesuai ukuran Anda</h1>
                <p class="mb-0 text-gray-300">
                    Pilih jenis kertas, tentukan ukuran potong, dan sistem akan menghitung kebutuhan plano
                    serta biaya secara otomatis. Pantau antrean produksi langsung dari akun Anda.
                </p>
            </div>
            <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
                @auth
                    @if (auth()->user()->isPelanggan())
                        <a href="{{ route('pelanggan.pesanan.index') }}" class="btn btn-light">Pesanan Saya</a>
                    @endif
                @else
                    <a href="{{ route('register') }}" class="btn btn-light">Daftar Akun</a>
                @endauth
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-end mb-3">
        <div>
            <h2 class="h4 mb-1">Etalase Jenis Kertas</h2>
            <p class="text-gray-600 mb-0">Semua harga dihitung per lembar plano.</p>
        </div>
        <span class="badge bg-secondary">{{ $daftarKertas->count() }} jenis kertas</span>
    </div>

    <div class="row">
        @forelse ($daftarKertas as $kertas)
            <div class="col-12 col-sm-6 col-lg-4 mb-4">
                <div class="card border-0 shadow-sm katalog-card">
                    <img src="{{ $kertas->gambar_url }}" alt="{{ $kertas->nama_kertas }}" class="card-img-top katalog-img">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h3 class="h5 mb-1">{{ $kertas->nama_kertas }}</h3>
                                @if ($kertas->gramatur)
                                    <span class="badge bg-light text-dark border">{{ $kertas->gramatur }}</span>
                                @endif
                            </div>
                            <span class="badge bg-{{ $kertas->stok_plano > 0 ? 'success' : 'danger' }}">
                                Stok {{ $kertas->stok_plano }} plano
                            </span>
                        </div>

                        <p class="text-gray-600 small mb-3">
                            {{ \Illuminate\Support\Str::limit($kertas->deskripsi, 110) ?: 'Kertas berkualitas untuk kebutuhan cetak dan kemasan.' }}
                        </p>

                        <div class="row g-2 mb-3 small">
                            <div class="col-6">
                                <div class="text-gray-500">Ukuran Plano</div>
                                <div class="fw-bold">{{ number_format($kertas->panjang_plano_cm, 0, ',', '.') }} &times; {{ number_format($kertas->lebar_plano_cm, 0, ',', '.') }} cm</div>
                            </div>
                            <div class="col-6">
                                <div class="text-gray-500">Harga / Plano</div>
                                <div class="fw-bold text-primary">Rp {{ number_format($kertas->harga_per_plano, 0, ',', '.') }}</div>
                            </div>
                        </div>

                        @if ($kertas->biaya_potong_per_plano > 0)
                            <div class="small text-gray-600 mb-3">
                                Biaya potong: Rp {{ number_format($kertas->biaya_potong_per_plano, 0, ',', '.') }} / plano
                            </div>
                        @endif

                        <div class="mt-auto d-flex gap-2">
                            <a href="{{ route('katalog.show', $kertas) }}" class="btn btn-outline-gray-500 btn-sm flex-fill">Detail</a>
                            <a href="{{ route('pelanggan.pesanan.create', $kertas) }}" class="btn btn-primary btn-sm flex-fill">
                                Pesan
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card border-0 shadow-sm p-5 text-center text-muted">
                    Belum ada jenis kertas aktif. Silakan hubungi pengelola toko.
                </div>
            </div>
        @endforelse
    </div>
@endsection
