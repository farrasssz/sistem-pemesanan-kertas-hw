@extends('layouts.admin.app')

@section('title', 'Dashboard Pengelola - HW Kertas')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4">
        <div class="d-block mb-4 mb-md-0">
            <h1 class="h4">Dashboard Pengelola</h1>
            <p class="mb-0">Ringkasan antrean produksi dan aktivitas toko kertas.</p>
        </div>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('pengelola.pesanan.create-whatsapp') }}" class="btn btn-sm btn-gray-800 me-2">+ Input Pesanan WA</a>
            <a href="{{ route('pengelola.jenis-kertas.create') }}" class="btn btn-sm btn-secondary">+ Jenis Kertas</a>
        </div>
    </div>

    <div class="row">
        <div class="col-12 col-sm-6 col-xl-3 mb-4">
            <div class="card border-0 shadow">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-gray-500 small">Pesanan Aktif</span>
                        <span class="badge bg-primary">{{ $totalAntrean }}</span>
                    </div>
                    <h2 class="h3 mb-0">{{ $totalAntrean }}</h2>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3 mb-4">
            <div class="card border-0 shadow">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-gray-500 small">Siap Diambil</span>
                        <span class="badge bg-success">{{ $siapDiambil }}</span>
                    </div>
                    <h2 class="h3 mb-0">{{ $siapDiambil }}</h2>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3 mb-4">
            <div class="card border-0 shadow">
                <div class="card-body">
                    <span class="text-gray-500 small">Pesanan Hari Ini</span>
                    <h2 class="h3 mb-0 mt-2">{{ $pesananHariIni }}</h2>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3 mb-4">
            <div class="card border-0 shadow">
                <div class="card-body">
                    <span class="text-gray-500 small">Pendapatan Lunas</span>
                    <h2 class="h4 mb-0 mt-2">Rp {{ number_format($pendapatanLunas, 0, ',', '.') }}</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow">
        <div class="card-header border-bottom d-flex justify-content-between align-items-center">
            <h2 class="h5 mb-0">Antrean Produksi Terdekat</h2>
            <a href="{{ route('pengelola.pesanan.index') }}" class="btn btn-sm btn-primary">Lihat Semua</a>
        </div>
        <div class="table-responsive">
            <table class="table table-centered table-nowrap mb-0 rounded">
                <thead class="thead-light">
                    <tr>
                        <th class="border-0 rounded-start">Urut</th>
                        <th class="border-0">Kode</th>
                        <th class="border-0">Pelanggan</th>
                        <th class="border-0">Kertas</th>
                        <th class="border-0">Total</th>
                        <th class="border-0">Status</th>
                        <th class="border-0 rounded-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($antrean as $item)
                        <tr>
                            <td><span class="badge bg-gray-800 fs-6">#{{ $item->nomor_urut }}</span></td>
                            <td class="fw-bold">{{ $item->kode_pesanan }}</td>
                            <td>{{ $item->user->nama }}</td>
                            <td>
                                {{ $item->detail->pluck('jenisKertas.nama_kertas')->unique()->implode(', ') }}
                            </td>
                            <td>Rp {{ number_format($item->total_harga, 0, ',', '.') }}</td>
                            <td><span class="badge bg-{{ $item->warnaStatus() }}">{{ $item->labelStatus() }}</span></td>
                            <td>
                                <a href="{{ route('pengelola.pesanan.show', $item) }}" class="btn btn-sm btn-info">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Belum ada antrean pesanan aktif.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-6 mb-4">
            <div class="card border-0 shadow card-body">
                <span class="text-gray-500">Total Pelanggan</span>
                <h3 class="h4 mt-2 mb-0">{{ $totalPelanggan }} akun</h3>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card border-0 shadow card-body">
                <span class="text-gray-500">Master Jenis Kertas</span>
                <h3 class="h4 mt-2 mb-0">{{ $totalKertas }} jenis</h3>
            </div>
        </div>
    </div>
@endsection
