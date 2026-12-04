@extends('layouts.pelanggan.app')

@section('title', $jenisKertas->nama_kertas . ' - HW Kertas')

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent px-0">
            <li class="breadcrumb-item"><a href="{{ route('katalog') }}">Katalog</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $jenisKertas->nama_kertas }}</li>
        </ol>
    </nav>

    <div class="card border-0 shadow-sm">
        <div class="row g-0">
            <div class="col-lg-5">
                <img src="{{ $jenisKertas->gambar_url }}" alt="{{ $jenisKertas->nama_kertas }}"
                    class="w-100 h-100 rounded-start" style="object-fit: cover; min-height: 320px; max-height: 460px;">
            </div>
            <div class="col-lg-7">
                <div class="card-body p-4 p-lg-5">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <h1 class="h3 mb-1">{{ $jenisKertas->nama_kertas }}</h1>
                            @if ($jenisKertas->gramatur)
                                <span class="badge bg-light text-dark border">{{ $jenisKertas->gramatur }}</span>
                            @endif
                        </div>
                        <span class="badge bg-{{ $jenisKertas->stok_plano > 0 ? 'success' : 'danger' }}">
                            Stok {{ $jenisKertas->stok_plano }} plano
                        </span>
                    </div>

                    <p class="text-gray-600">{{ $jenisKertas->deskripsi }}</p>

                    <div class="row g-3 my-4">
                        <div class="col-sm-6">
                            <div class="border rounded p-3">
                                <div class="small text-gray-500">Ukuran Plano</div>
                                <div class="h5 mb-0">{{ number_format($jenisKertas->panjang_plano_cm, 0, ',', '.') }} &times; {{ number_format($jenisKertas->lebar_plano_cm, 0, ',', '.') }} cm</div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="border rounded p-3">
                                <div class="small text-gray-500">Harga per Plano</div>
                                <div class="h5 mb-0 text-primary">Rp {{ number_format($jenisKertas->harga_per_plano, 0, ',', '.') }}</div>
                            </div>
                        </div>
                    </div>

                    @if ($jenisKertas->biaya_potong_per_plano > 0)
                        <p class="small text-gray-600">
                            Biaya jasa potong: Rp {{ number_format($jenisKertas->biaya_potong_per_plano, 0, ',', '.') }} per plano.
                        </p>
                    @else
                        <p class="small text-success">Jasa potong gratis untuk jenis kertas ini.</p>
                    @endif

                    <a href="{{ route('pelanggan.pesanan.create', $jenisKertas) }}" class="btn btn-primary btn-lg mt-3">
                        Pesan &amp; Hitung Potongan
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
