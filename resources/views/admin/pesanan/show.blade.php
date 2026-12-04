@extends('layouts.admin.app')

@section('title', 'Detail Pesanan ' . $pesanan->kode_pesanan . ' - HW Kertas')

@section('content')
    @php
        $teksWa = 'Halo ' . $pesanan->user->nama . ', pesanan ' . $pesanan->kode_pesanan . ' sudah SIAP DIAMBIL di HW Kertas. Silakan datang ke toko. Terima kasih.';
    @endphp

    <div class="d-flex justify-content-between align-items-start flex-wrap py-4">
        <div>
            <h1 class="h4 mb-2">{{ $pesanan->kode_pesanan }}</h1>
            <span class="badge bg-{{ $pesanan->warnaStatus() }}">{{ $pesanan->labelStatus() }}</span>
            <span class="badge bg-secondary">Urutan #{{ $pesanan->nomor_urut }}</span>
            <span class="badge bg-light text-dark border">{{ $pesanan->sumber_pesanan === 'whatsapp' ? 'WhatsApp' : 'Web' }}</span>
            <div class="small text-gray-600 mt-2">{{ $pesanan->created_at->format('d/m/Y H:i') }}</div>
        </div>
        <div class="d-flex gap-2 flex-wrap mt-3 mt-lg-0">
            <a href="{{ route('pengelola.pesanan.cetak', $pesanan) }}" target="_blank" class="btn btn-outline-primary">Cetak Lembar Potong</a>
            @if ($pesanan->user->no_wa)
                <a href="https://wa.me/{{ preg_replace('/\D/', '', $pesanan->user->no_wa) }}?text={{ rawurlencode($teksWa) }}"
                    target="_blank" class="btn btn-success">Kirim Info via WhatsApp</a>
            @endif
            <a href="{{ route('pengelola.pesanan.index') }}" class="btn btn-outline-gray-500">Kembali</a>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-8">
            <div class="card border-0 shadow mb-4">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h2 class="h6 mb-0">Rincian Item Potong</h2>
                    <span class="small text-gray-600">{{ $pesanan->detail->count() }} item</span>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th class="border-0">Kertas</th>
                                <th class="border-0">Ukuran Plano</th>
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
                                    <td class="fw-bold">{{ $detail->jenisKertas->nama_kertas }}</td>
                                    <td>{{ number_format($detail->jenisKertas->panjang_plano_cm, 0, ',', '.') }} &times; {{ number_format($detail->jenisKertas->lebar_plano_cm, 0, ',', '.') }} cm</td>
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
                                <th colspan="7" class="text-end border-0">Total Harga</th>
                                <th class="text-end border-0 text-primary">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</th>
                            </tr>
                            <tr>
                                <td colspan="7" class="text-end border-0 text-gray-600">Total lembar / plano</td>
                                <td class="text-end border-0">{{ $pesanan->totalLembar() }} lembar / {{ $pesanan->totalPlano() }} plano</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="card border-0 shadow h-100">
                        <div class="card-header bg-white"><h2 class="h6 mb-0">Catatan Pelanggan</h2></div>
                        <div class="card-body">
                            <p class="mb-0 text-gray-700">{{ $pesanan->catatan_pelanggan ?: 'Tidak ada catatan.' }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="card border-0 shadow h-100">
                        <div class="card-header bg-white"><h2 class="h6 mb-0">Catatan Pengelola</h2></div>
                        <div class="card-body">
                            <p class="mb-0 text-gray-700">{{ $pesanan->catatan_pengelola ?: 'Tidak ada catatan.' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow mb-4">
                <div class="card-header bg-white"><h2 class="h6 mb-0">Riwayat Perubahan Pesanan</h2></div>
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

        <div class="col-xl-4">
            <div class="card border-0 shadow mb-4">
                <div class="card-header bg-white"><h2 class="h6 mb-0">Pelanggan</h2></div>
                <div class="card-body small">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-gray-600">Nama</span>
                        <span class="fw-bold">{{ $pesanan->user->nama }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-gray-600">Email</span>
                        <span>{{ $pesanan->user->email }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-gray-600">No. WA</span>
                        <span>{{ $pesanan->user->no_wa ?: '-' }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-gray-600">Hak Teken</span>
                        <span class="badge bg-{{ $pesanan->user->boleh_teken ? 'success' : 'secondary' }}">
                            {{ $pesanan->user->boleh_teken ? 'Bisa Teken' : 'Tidak' }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow mb-4">
                <div class="card-header bg-white"><h2 class="h6 mb-0">Pembayaran</h2></div>
                <div class="card-body">
                    @if ($pesanan->pembayaran)
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-gray-600">Metode</span>
                            <span class="fw-bold">{{ $pesanan->pembayaran->labelMetode() }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-gray-600">Status</span>
                            <span class="badge bg-{{ $pesanan->pembayaran->warnaStatus() }}">{{ $pesanan->pembayaran->labelStatus() }}</span>
                        </div>
                        @if ($pesanan->pembayaran->tanggal_bayar)
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-gray-600">Tanggal Bayar</span>
                                <span>{{ $pesanan->pembayaran->tanggal_bayar->format('d/m/Y H:i') }}</span>
                            </div>
                        @endif
                        @if ($pesanan->pembayaran->bukti_url)
                            <a href="{{ $pesanan->pembayaran->bukti_url }}" target="_blank" class="btn btn-sm btn-outline-primary w-100 mb-2">Lihat Bukti Transfer</a>
                        @endif

                        @if ($pesanan->pembayaran->status_pembayaran !== 'lunas')
                            @if ($pesanan->pembayaran->metode_pembayaran === 'transfer' && ! $pesanan->pembayaran->bukti_transfer)
                                <div class="alert alert-warning small mb-0">Bukti transfer belum diunggah pelanggan.</div>
                            @else
                                <form method="POST" action="{{ route('pengelola.pesanan.verifikasi-pembayaran', $pesanan) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-success w-100">Verifikasi &amp; Tandai Lunas</button>
                                </form>
                            @endif
                        @endif
                    @else
                        <p class="text-muted mb-0">Data pembayaran tidak tersedia.</p>
                    @endif
                </div>
            </div>

            <div class="card border-0 shadow mb-4">
                <div class="card-header bg-white"><h2 class="h6 mb-0">Ubah Status Produksi</h2></div>
                <div class="card-body">
                    <form method="POST" action="{{ route('pengelola.pesanan.status', $pesanan) }}">
                        @csrf
                        @method('PATCH')
                        <div class="mb-3">
                            <label for="status_pesanan" class="form-label">Status</label>
                            <select name="status_pesanan" id="status_pesanan" class="form-select" required>
                                @foreach (\App\Models\Pesanan::STATUS as $key => $label)
                                    <option value="{{ $key }}" {{ $pesanan->status_pesanan === $key ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="catatan_pengelola" class="form-label">Catatan Pengelola</label>
                            <textarea name="catatan_pengelola" id="catatan_pengelola" rows="2" class="form-control">{{ $pesanan->catatan_pengelola }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Simpan Status</button>
                    </form>
                </div>
            </div>

            <div class="card border-0 shadow mb-4">
                <div class="card-header bg-white"><h2 class="h6 mb-0">Ubah Nomor Urut Antrean</h2></div>
                <div class="card-body">
                    <form method="POST" action="{{ route('pengelola.pesanan.nomor-urut', $pesanan) }}">
                        @csrf
                        @method('PATCH')
                        <div class="mb-3">
                            <label for="nomor_urut" class="form-label">Nomor Urut</label>
                            <input type="number" min="1" name="nomor_urut" id="nomor_urut" class="form-control"
                                value="{{ old('nomor_urut', $pesanan->nomor_urut) }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="alasan" class="form-label">Alasan Perubahan <span class="text-danger">*</span></label>
                            <textarea name="alasan" id="alasan" rows="2" class="form-control" placeholder="Contoh: pesanan prioritas pelanggan langganan." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-secondary w-100">Perbarui Nomor Urut</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
