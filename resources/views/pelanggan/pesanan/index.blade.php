@extends('layouts.pelanggan.app')

@section('title', 'Pesanan Saya - HW Kertas')

@section('content')
    <div class="d-flex justify-content-between align-items-end flex-wrap mb-4">
        <div>
            <h1 class="h3 mb-1">Pesanan Saya</h1>
            <p class="text-gray-600 mb-0">Pantau status produksi dan riwayat pesanan Anda.</p>
        </div>
        <a href="{{ route('katalog') }}" class="btn btn-primary mt-3 mt-md-0">+ Pesanan Baru</a>
    </div>

    @forelse ($daftarPesanan as $pesanan)
        @if ($pesanan->status_pesanan === 'siap_diambil')
            <div class="alert alert-success d-flex align-items-center justify-content-between flex-wrap">
                <div>
                    <strong>Pesanan {{ $pesanan->kode_pesanan }} siap diambil!</strong>
                    <div class="small">Silakan datang ke toko pada jam operasional.</div>
                </div>
                <a href="{{ route('pelanggan.pesanan.show', $pesanan) }}" class="btn btn-success btn-sm mt-2 mt-sm-0">Lihat Detail</a>
            </div>
        @endif

        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-lg-3 mb-3 mb-lg-0">
                        <div class="small text-gray-500">Kode Pesanan</div>
                        <div class="h5 mb-1">{{ $pesanan->kode_pesanan }}</div>
                        <div class="small text-gray-600">{{ $pesanan->created_at->format('d/m/Y H:i') }}</div>
                    </div>
                    <div class="col-lg-3 mb-3 mb-lg-0">
                        <div class="small text-gray-500">Kertas</div>
                        <div class="fw-bold">{{ $pesanan->detail->pluck('jenisKertas.nama_kertas')->unique()->implode(', ') }}</div>
                        <div class="small text-gray-600">{{ $pesanan->detail->count() }} ukuran potong</div>
                    </div>
                    <div class="col-lg-2 mb-3 mb-lg-0">
                        <div class="small text-gray-500">Total</div>
                        <div class="fw-bold text-primary">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</div>
                        <div class="small text-gray-600">{{ $pesanan->pembayaran?->labelMetode() }}</div>
                    </div>
                    <div class="col-lg-2 mb-3 mb-lg-0">
                        <span class="badge bg-{{ $pesanan->warnaStatus() }}">{{ $pesanan->labelStatus() }}</span>
                        @if ($pesanan->pembayaran)
                            <div class="mt-1">
                                <span class="badge bg-{{ $pesanan->pembayaran->warnaStatus() }}">{{ $pesanan->pembayaran->labelStatus() }}</span>
                            </div>
                        @endif
                    </div>
                    <div class="col-lg-2 text-lg-end">
                        <a href="{{ route('pelanggan.pesanan.show', $pesanan) }}" class="btn btn-sm btn-primary w-100 mb-2">Detail</a>
                        @if ($pesanan->sudahFinal())
                            <form method="POST" action="{{ route('pelanggan.pesanan.pesan-ulang', $pesanan) }}">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-primary w-100">Pesan Ulang</button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="card border-0 shadow-sm p-5 text-center">
            <h2 class="h5">Belum ada pesanan</h2>
            <p class="text-gray-600">Mulai pesan potongan kertas custom dari katalog.</p>
            <div><a href="{{ route('katalog') }}" class="btn btn-primary">Buka Katalog</a></div>
        </div>
    @endforelse

    <div class="mt-3">
        {{ $daftarPesanan->links('pagination::bootstrap-5') }}
    </div>
@endsection
