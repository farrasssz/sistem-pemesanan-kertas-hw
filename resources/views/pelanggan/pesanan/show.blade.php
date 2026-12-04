@extends('layouts.pelanggan.app')

@section('title', 'Detail Pesanan ' . $pesanan->kode_pesanan . ' - HW Kertas')

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent px-0">
            <li class="breadcrumb-item"><a href="{{ route('pelanggan.pesanan.index') }}">Pesanan Saya</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $pesanan->kode_pesanan }}</li>
        </ol>
    </nav>

    @if ($pesanan->status_pesanan === 'siap_diambil')
        <div class="alert alert-success border-0 shadow-sm mb-4">
            <h2 class="h5 mb-1">Pesanan Anda siap diambil!</h2>
            <p class="mb-0">Kode pesanan <strong>{{ $pesanan->kode_pesanan }}</strong> sudah selesai dipotong. Silakan ambil di toko.</p>
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-start flex-wrap mb-4">
        <div>
            <h1 class="h3 mb-2">{{ $pesanan->kode_pesanan }}</h1>
            <span class="badge bg-{{ $pesanan->warnaStatus() }}">{{ $pesanan->labelStatus() }}</span>
            <span class="badge bg-secondary">Urutan #{{ $pesanan->nomor_urut }}</span>
            <span class="badge bg-light text-dark border">{{ $pesanan->sumber_pesanan === 'whatsapp' ? 'Via WhatsApp' : 'Via Web' }}</span>
            <div class="small text-gray-600 mt-2">Dibuat {{ $pesanan->created_at->format('d/m/Y H:i') }}</div>
        </div>
        <div class="d-flex gap-2 flex-wrap mt-3 mt-lg-0">
            @if ($pesanan->bisaDiubahPelanggan())
                <a href="{{ route('pelanggan.pesanan.edit', $pesanan) }}" class="btn btn-outline-primary">Ubah Ukuran/Jumlah</a>
                <form method="POST" action="{{ route('pelanggan.pesanan.batal', $pesanan) }}"
                    onsubmit="return confirm('Batalkan pesanan ini?');">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger">Batalkan Pesanan</button>
                </form>
            @endif
            @if ($pesanan->sudahFinal())
                <form method="POST" action="{{ route('pelanggan.pesanan.pesan-ulang', $pesanan) }}">
                    @csrf
                    <button type="submit" class="btn btn-primary">Pesan Ulang</button>
                </form>
            @endif
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h2 class="h6 mb-0">Rincian Item Potong</h2>
                    <span class="small text-gray-600">{{ $pesanan->detail->count() }} item</span>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th class="border-0">Kertas</th>
                                <th class="border-0">Ukuran Potong</th>
                                <th class="border-0">Diminta</th>
                                <th class="border-0">Orientasi</th>
                                <th class="border-0">Hasil/Plano</th>
                                <th class="border-0">Plano</th>
                                <th class="border-0 text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pesanan->detail as $detail)
                                <tr>
                                    <td>
                                        <div class="fw-bold">{{ $detail->jenisKertas->nama_kertas }}</div>
                                        <div class="small text-gray-500">
                                            {{ number_format($detail->jenisKertas->panjang_plano_cm, 0, ',', '.') }} &times;
                                            {{ number_format($detail->jenisKertas->lebar_plano_cm, 0, ',', '.') }} cm
                                        </div>
                                    </td>
                                    <td>{{ number_format($detail->panjang_potong_cm, 2, ',', '.') }} &times; {{ number_format($detail->lebar_potong_cm, 2, ',', '.') }} cm</td>
                                    <td>{{ $detail->jumlah_potongan_diminta }} lembar</td>
                                    <td><span class="badge bg-light text-dark border">{{ $detail->labelOrientasi() }}</span></td>
                                    <td>{{ $detail->hasil_per_plano }} lembar</td>
                                    <td>{{ $detail->jumlah_plano_dipakai }} plano</td>
                                    <td class="text-end fw-bold">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="6" class="text-end border-0">Total Harga</th>
                                <th class="text-end border-0 text-primary">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            @if ($pesanan->catatan_pelanggan)
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <h2 class="h6">Catatan Anda</h2>
                        <p class="mb-0 text-gray-700">{{ $pesanan->catatan_pelanggan }}</p>
                    </div>
                </div>
            @endif

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h2 class="h6 mb-0">Riwayat Perubahan Pesanan</h2>
                </div>
                <div class="card-body">
                    @forelse ($pesanan->logPerubahan as $log)
                        <div class="d-flex mb-3">
                            <div class="me-3">
                                <span class="badge bg-light text-dark border">{{ $log->created_at->format('d/m H:i') }}</span>
                            </div>
                            <div>
                                <div class="fw-bold">{{ $log->aksi }}</div>
                                <div class="small text-gray-600">{{ $log->keterangan }}</div>
                                <div class="small text-gray-500">oleh {{ $log->user?->nama ?? 'Sistem' }}</div>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted mb-0">Belum ada riwayat perubahan.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h2 class="h6 mb-0">Pembayaran</h2>
                </div>
                <div class="card-body">
                    @if ($pesanan->pembayaran)
                        <div class="mb-2 d-flex justify-content-between">
                            <span class="text-gray-600">Metode</span>
                            <span class="fw-bold">{{ $pesanan->pembayaran->labelMetode() }}</span>
                        </div>
                        <div class="mb-2 d-flex justify-content-between">
                            <span class="text-gray-600">Status</span>
                            <span class="badge bg-{{ $pesanan->pembayaran->warnaStatus() }}">{{ $pesanan->pembayaran->labelStatus() }}</span>
                        </div>
                        @if ($pesanan->pembayaran->tanggal_bayar)
                            <div class="mb-2 d-flex justify-content-between">
                                <span class="text-gray-600">Tanggal Bayar</span>
                                <span>{{ $pesanan->pembayaran->tanggal_bayar->format('d/m/Y') }}</span>
                            </div>
                        @endif
                        @if ($pesanan->pembayaran->bukti_url)
                            <a href="{{ $pesanan->pembayaran->bukti_url }}" target="_blank" class="btn btn-sm btn-outline-primary w-100 mt-2">Lihat Bukti Transfer</a>
                        @endif

                        @if ($pesanan->pembayaran->metode_pembayaran === 'transfer' && $pesanan->pembayaran->status_pembayaran !== 'lunas' && $pesanan->status_pesanan !== 'dibatalkan')
                            <hr>
                            <form method="POST" action="{{ route('pelanggan.pesanan.upload-bukti', $pesanan) }}" enctype="multipart/form-data">
                                @csrf
                                <label for="bukti_transfer" class="form-label small fw-bold">Unggah Bukti Transfer</label>
                                <input type="file" name="bukti_transfer" id="bukti_transfer" class="form-control form-control-sm mb-2" accept=".jpg,.jpeg,.png" required>
                                <button type="submit" class="btn btn-primary btn-sm w-100">Kirim Bukti</button>
                                <div class="small text-gray-600 mt-1">JPG/JPEG/PNG maksimal 2 MB.</div>
                            </form>
                        @endif
                    @else
                        <p class="text-muted mb-0">Data pembayaran belum tersedia.</p>
                    @endif
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h2 class="h6 mb-0">Informasi Pesanan</h2>
                </div>
                <div class="card-body small">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-gray-600">Pemesan</span>
                        <span class="fw-bold">{{ $pesanan->user->nama }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-gray-600">No. WhatsApp</span>
                        <span>{{ $pesanan->user->no_wa ?: '-' }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-gray-600">Total Lembar</span>
                        <span class="fw-bold">{{ $pesanan->totalLembar() }} lembar</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-gray-600">Total Plano</span>
                        <span class="fw-bold">{{ $pesanan->totalPlano() }} plano</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('partials.upload-bukti')
@endsection
