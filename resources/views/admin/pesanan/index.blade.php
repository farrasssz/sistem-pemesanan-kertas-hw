@extends('layouts.admin.app')

@section('title', 'Antrean Pesanan - HW Kertas')

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap py-4">
        <div class="mb-3 mb-md-0">
            <h1 class="h4 mb-1">Antrean Pesanan</h1>
            <p class="mb-0 text-gray-600">Pesanan aktif diurutkan berdasarkan nomor urut produksi.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('pengelola.pesanan.create-whatsapp') }}" class="btn btn-primary">+ Input Pesanan WA</a>
        </div>
    </div>

    <div class="card border-0 shadow">
        <div class="card-body border-bottom">
            <form method="GET" action="{{ route('pengelola.pesanan.index') }}" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small mb-1">Cari</label>
                    <input type="text" name="search" class="form-control" placeholder="Kode pesanan atau nama pelanggan" value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label small mb-1">Status</label>
                    <select name="status" class="form-select" onchange="this.form.submit()">
                        <option value="" {{ request('status') === null ? 'selected' : '' }}>Antrean Aktif</option>
                        <option value="semua" {{ request('status') === 'semua' ? 'selected' : '' }}>Semua Pesanan</option>
                        @foreach (\App\Models\Pesanan::STATUS as $key => $label)
                            <option value="{{ $key }}" {{ request('status') === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-secondary w-100">Terapkan</button>
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-centered table-nowrap mb-0 rounded align-middle">
                <thead class="thead-light">
                    <tr>
                        <th class="border-0">Urut</th>
                        <th class="border-0">Kode</th>
                        <th class="border-0">Pelanggan</th>
                        <th class="border-0">Kertas &amp; Item</th>
                        <th class="border-0">Total</th>
                        <th class="border-0">Status Produksi</th>
                        <th class="border-0">Pembayaran</th>
                        <th class="border-0 text-end rounded-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftarPesanan as $pesanan)
                        <tr>
                            <td><span class="badge bg-gray-800 fs-6">#{{ $pesanan->nomor_urut }}</span></td>
                            <td>
                                <div class="fw-bold">{{ $pesanan->kode_pesanan }}</div>
                                <div class="small text-gray-500">{{ $pesanan->created_at->format('d/m/Y H:i') }}</div>
                                @if ($pesanan->sumber_pesanan === 'whatsapp')
                                    <span class="badge bg-success">WA</span>
                                @endif
                            </td>
                            <td>
                                <div class="fw-bold">{{ $pesanan->user->nama }}</div>
                                <div class="small text-gray-500">{{ $pesanan->user->no_wa ?: '-' }}</div>
                            </td>
                            <td>
                                <div>{{ $pesanan->detail->pluck('jenisKertas.nama_kertas')->unique()->implode(', ') }}</div>
                                <div class="small text-gray-500">{{ $pesanan->detail->count() }} ukuran, {{ $pesanan->totalLembar() }} lembar</div>
                            </td>
                            <td class="fw-bold text-primary">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</td>
                            <td><span class="badge bg-{{ $pesanan->warnaStatus() }}">{{ $pesanan->labelStatus() }}</span></td>
                            <td>
                                @if ($pesanan->pembayaran)
                                    <span class="badge bg-{{ $pesanan->pembayaran->warnaStatus() }}">{{ $pesanan->pembayaran->labelStatus() }}</span>
                                    <div class="small text-gray-500">{{ $pesanan->pembayaran->labelMetode() }}</div>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('pengelola.pesanan.show', $pesanan) }}" class="btn btn-sm btn-info">Detail</a>
                                @if ($pesanan->status_pesanan === 'siap_diambil' && $pesanan->user->no_wa)
                                    @php
                                        $teksWa = 'Halo ' . $pesanan->user->nama . ', pesanan ' . $pesanan->kode_pesanan . ' sudah SIAP DIAMBIL di HW Kertas. Silakan datang ke toko. Terima kasih.';
                                    @endphp
                                    <a href="https://wa.me/{{ preg_replace('/\D/', '', $pesanan->user->no_wa) }}?text={{ rawurlencode($teksWa) }}"
                                        target="_blank" class="btn btn-sm btn-success">WA</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">Tidak ada pesanan pada filter ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-footer bg-white">
            {{ $daftarPesanan->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endsection
