@extends('layouts.admin.app')

@section('title', 'Master Jenis Kertas - HW Kertas')

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap py-4">
        <div class="mb-3 mb-md-0">
            <h1 class="h4 mb-1">Master Jenis Kertas</h1>
            <p class="mb-0 text-gray-600">Kelola katalog kertas, harga, stok, dan foto produk.</p>
        </div>
        <a href="{{ route('pengelola.jenis-kertas.create') }}" class="btn btn-primary">+ Tambah Jenis Kertas</a>
    </div>

    <div class="card border-0 shadow">
        <div class="card-body border-bottom">
            <form method="GET" action="{{ route('pengelola.jenis-kertas.index') }}" class="row g-2">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" placeholder="Cari nama kertas..." value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-secondary w-100">Cari</button>
                </div>
            </form>
        </div>
        <div class="table-responsive">
            <table class="table table-centered table-nowrap mb-0 rounded align-middle">
                <thead class="thead-light">
                    <tr>
                        <th class="border-0">Foto</th>
                        <th class="border-0">Nama Kertas</th>
                        <th class="border-0">Gramatur</th>
                        <th class="border-0">Plano</th>
                        <th class="border-0">Harga/Plano</th>
                        <th class="border-0">Biaya Potong</th>
                        <th class="border-0">Stok</th>
                        <th class="border-0">Status</th>
                        <th class="border-0 text-end rounded-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftarKertas as $kertas)
                        <tr>
                            <td>
                                <img src="{{ $kertas->gambar_url }}" alt="{{ $kertas->nama_kertas }}" class="rounded border"
                                    style="width:64px;height:48px;object-fit:cover;">
                            </td>
                            <td>
                                <div class="fw-bold">{{ $kertas->nama_kertas }}</div>
                                <div class="small text-gray-500">{{ \Illuminate\Support\Str::limit($kertas->deskripsi, 50) }}</div>
                            </td>
                            <td>{{ $kertas->gramatur ?: '-' }}</td>
                            <td>{{ number_format($kertas->panjang_plano_cm, 0, ',', '.') }} &times; {{ number_format($kertas->lebar_plano_cm, 0, ',', '.') }} cm</td>
                            <td>Rp {{ number_format($kertas->harga_per_plano, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($kertas->biaya_potong_per_plano, 0, ',', '.') }}</td>
                            <td>{{ $kertas->stok_plano }}</td>
                            <td>
                                <span class="badge bg-{{ $kertas->is_aktif ? 'success' : 'secondary' }}">
                                    {{ $kertas->is_aktif ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('pengelola.jenis-kertas.edit', $kertas) }}" class="btn btn-sm btn-info">Edit</a>
                                <form method="POST" action="{{ route('pengelola.jenis-kertas.destroy', $kertas) }}" class="d-inline"
                                    onsubmit="return confirm('Hapus jenis kertas ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">Belum ada data jenis kertas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white">
            {{ $daftarKertas->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endsection
