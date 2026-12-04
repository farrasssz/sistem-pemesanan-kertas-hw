@extends('layouts.admin.app')

@section('title', 'Pelanggan & Hak Teken - HW Kertas')

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap py-4">
        <div class="mb-3 mb-md-0">
            <h1 class="h4 mb-1">Pelanggan &amp; Hak Teken</h1>
            <p class="mb-0 text-gray-600">Aktifkan hak teken hanya untuk pelanggan langganan yang dipercaya.</p>
        </div>
        <a href="{{ route('pengelola.pesanan.create-whatsapp') }}" class="btn btn-primary">+ Input Pesanan WA</a>
    </div>

    <div class="card border-0 shadow">
        <div class="card-body border-bottom">
            <form method="GET" action="{{ route('pengelola.pelanggan.index') }}" class="row g-2">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" placeholder="Cari nama, email, atau no. WA..." value="{{ request('search') }}">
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
                        <th class="border-0">Nama</th>
                        <th class="border-0">Email</th>
                        <th class="border-0">No. WhatsApp</th>
                        <th class="border-0">Jumlah Pesanan</th>
                        <th class="border-0">Hak Teken</th>
                        <th class="border-0 text-end rounded-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftarPelanggan as $pelanggan)
                        <tr>
                            <td class="fw-bold">{{ $pelanggan->nama }}</td>
                            <td>{{ $pelanggan->email }}</td>
                            <td>{{ $pelanggan->no_wa ?: '-' }}</td>
                            <td>{{ $pelanggan->pesanan_count }} pesanan</td>
                            <td>
                                <span class="badge bg-{{ $pelanggan->boleh_teken ? 'success' : 'secondary' }}">
                                    {{ $pelanggan->boleh_teken ? 'Bisa Teken' : 'Tidak' }}
                                </span>
                            </td>
                            <td class="text-end">
                                <form method="POST" action="{{ route('pengelola.pelanggan.toggle-teken', $pelanggan) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm {{ $pelanggan->boleh_teken ? 'btn-outline-danger' : 'btn-outline-success' }}">
                                        {{ $pelanggan->boleh_teken ? 'Cabut Hak Teken' : 'Aktifkan Teken' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Belum ada pelanggan terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white">
            {{ $daftarPelanggan->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endsection
