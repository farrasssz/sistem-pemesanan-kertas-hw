@php
    $isEdit = ($mode ?? 'create') === 'edit';
    $itemAwal = old('items');

    if ($itemAwal === null) {
        if ($isEdit) {
            $itemAwal = $pesanan->detail->map(function ($detail) {
                return [
                    'panjang_potong_cm' => $detail->panjang_potong_cm,
                    'lebar_potong_cm' => $detail->lebar_potong_cm,
                    'jumlah_potongan_diminta' => $detail->jumlah_potongan_diminta,
                ];
            })->toArray();
        } else {
            $itemAwal = [['panjang_potong_cm' => '', 'lebar_potong_cm' => '', 'jumlah_potongan_diminta' => 1]];
        }
    }

    $hargaSatuan = $jenisKertas->harga_satuan_plano;
@endphp

<form method="POST" action="{{ $isEdit ? route('pelanggan.pesanan.update', $pesanan) : route('pelanggan.pesanan.store') }}"
    enctype="multipart/form-data" id="form-pesanan" data-panjang-plano="{{ $jenisKertas->panjang_plano_cm }}"
    data-lebar-plano="{{ $jenisKertas->lebar_plano_cm }}" data-harga-satuan="{{ $hargaSatuan }}">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @else
        <input type="hidden" name="jenis_kertas_id" value="{{ $jenisKertas->id }}">
    @endif

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-2 mb-3 mb-md-0">
                    <img src="{{ $jenisKertas->gambar_url }}" alt="{{ $jenisKertas->nama_kertas }}"
                        class="img-fluid rounded" style="height:80px;width:100%;object-fit:cover;">
                </div>
                <div class="col-md-5 mb-3 mb-md-0">
                    <h2 class="h5 mb-1">{{ $jenisKertas->nama_kertas }}</h2>
                    <div class="small text-gray-600">{{ $jenisKertas->gramatur ?: 'Tanpa gramatur' }}</div>
                </div>
                <div class="col-md-5">
                    <div class="row small">
                        <div class="col-6">
                            <div class="text-gray-500">Plano</div>
                            <div class="fw-bold">{{ number_format($jenisKertas->panjang_plano_cm, 0, ',', '.') }} &times; {{ number_format($jenisKertas->lebar_plano_cm, 0, ',', '.') }} cm</div>
                        </div>
                        <div class="col-6">
                            <div class="text-gray-500">Harga Satuan</div>
                            <div class="fw-bold text-primary">Rp {{ number_format($hargaSatuan, 0, ',', '.') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <div>
                <h3 class="h6 mb-0">Ukuran Potong</h3>
                <small class="text-gray-600">Tambahkan satu atau lebih ukuran dalam satu pesanan.</small>
            </div>
            <button type="button" class="btn btn-sm btn-outline-primary" id="tambah-item">+ Tambah Ukuran</button>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0 align-middle" id="tabel-item">
                    <thead class="thead-light">
                        <tr>
                            <th class="border-0">Panjang (cm)</th>
                            <th class="border-0">Lebar (cm)</th>
                            <th class="border-0">Jumlah Lembar</th>
                            <th class="border-0">Hasil / Plano</th>
                            <th class="border-0">Plano Dipakai</th>
                            <th class="border-0">Subtotal</th>
                            <th class="border-0"></th>
                        </tr>
                    </thead>
                    <tbody id="body-item">
                        @foreach ($itemAwal as $index => $item)
                            <tr class="baris-item">
                                <td>
                                    <input type="number" step="0.01" min="0.1" name="items[{{ $index }}][panjang_potong_cm]"
                                        class="form-control form-control-sm input-panjang" value="{{ $item['panjang_potong_cm'] ?? '' }}" required>
                                </td>
                                <td>
                                    <input type="number" step="0.01" min="0.1" name="items[{{ $index }}][lebar_potong_cm]"
                                        class="form-control form-control-sm input-lebar" value="{{ $item['lebar_potong_cm'] ?? '' }}" required>
                                </td>
                                <td>
                                    <input type="number" min="1" name="items[{{ $index }}][jumlah_potongan_diminta]"
                                        class="form-control form-control-sm input-jumlah" value="{{ $item['jumlah_potongan_diminta'] ?? 1 }}" required>
                                </td>
                                <td>
                                    <div class="small fw-bold hasil-info">-</div>
                                    <div class="small text-gray-500 orientasi-info"></div>
                                </td>
                                <td><span class="fw-bold plano-info">-</span></td>
                                <td><span class="fw-bold subtotal-info">Rp 0</span></td>
                                <td class="text-end">
                                    <button type="button" class="btn btn-sm btn-outline-danger hapus-item" title="Hapus baris">&times;</button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white">
            <div class="row text-end small">
                <div class="col-md-4 mb-2 mb-md-0">
                    <span class="text-gray-600">Total Lembar:</span>
                    <span class="fw-bold" id="total-lembar">0</span>
                </div>
                <div class="col-md-4 mb-2 mb-md-0">
                    <span class="text-gray-600">Total Plano:</span>
                    <span class="fw-bold" id="total-plano">0</span>
                </div>
                <div class="col-md-4">
                    <span class="text-gray-600">Estimasi Total:</span>
                    <span class="h5 text-primary ms-1" id="total-harga">Rp 0</span>
                </div>
            </div>
        </div>
    </div>

    @unless ($isEdit)
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <h3 class="h6 mb-3">Metode Pembayaran</h3>

                <div class="form-check mb-2">
                    <input class="form-check-input" type="radio" name="metode_pembayaran" id="metode-transfer"
                        value="transfer" {{ old('metode_pembayaran', 'transfer') === 'transfer' ? 'checked' : '' }}>
                    <label class="form-check-label" for="metode-transfer">
                        Transfer Bank
                        <span class="d-block small text-gray-600">Unggah bukti transfer setelah pesanan dibuat.</span>
                    </label>
                </div>

                <div class="form-check mb-2">
                    <input class="form-check-input" type="radio" name="metode_pembayaran" id="metode-tunai"
                        value="tunai" {{ old('metode_pembayaran') === 'tunai' ? 'checked' : '' }}>
                    <label class="form-check-label" for="metode-tunai">
                        Tunai di Toko
                        <span class="d-block small text-gray-600">Pembayaran dilakukan saat pengambilan.</span>
                    </label>
                </div>

                @if (auth()->user()->boleh_teken)
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" name="metode_pembayaran" id="metode-teken"
                            value="teken" {{ old('metode_pembayaran') === 'teken' ? 'checked' : '' }}>
                        <label class="form-check-label" for="metode-teken">
                            Teken (Kredit Pelanggan)
                            <span class="badge bg-success ms-1">Bisa Teken</span>
                            <span class="d-block small text-gray-600">Pesanan langsung masuk antrean, pelunasan kemudian.</span>
                        </label>
                    </div>
                @endif

                <div class="mt-3" id="area-bukti">
                    <label for="bukti_transfer" class="form-label">Bukti Transfer (opsional)</label>
                    <input type="file" name="bukti_transfer" id="bukti_transfer" class="form-control" accept=".jpg,.jpeg,.png">
                    <small class="text-gray-600">JPG, JPEG, atau PNG maksimal 2 MB.</small>
                </div>
            </div>
        </div>
    @endunless

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <label for="catatan_pelanggan" class="form-label">Catatan untuk Pengelola (opsional)</label>
            <textarea name="catatan_pelanggan" id="catatan_pelanggan" rows="3" class="form-control"
                placeholder="Contoh: mohon dipotong rapi, ambil sore hari.">{{ old('catatan_pelanggan', $isEdit ? $pesanan->catatan_pelanggan : '') }}</textarea>
        </div>
    </div>

    <div class="d-flex justify-content-between">
        <a href="{{ $isEdit ? route('pelanggan.pesanan.show', $pesanan) : route('katalog') }}" class="btn btn-outline-gray-500">Kembali</a>
        <button type="submit" class="btn btn-primary btn-lg">{{ $isEdit ? 'Simpan Perubahan' : 'Buat Pesanan' }}</button>
    </div>
</form>

<template id="template-item">
    <tr class="baris-item">
        <td><input type="number" step="0.01" min="0.1" name="items[__INDEX__][panjang_potong_cm]" class="form-control form-control-sm input-panjang" required></td>
        <td><input type="number" step="0.01" min="0.1" name="items[__INDEX__][lebar_potong_cm]" class="form-control form-control-sm input-lebar" required></td>
        <td><input type="number" min="1" name="items[__INDEX__][jumlah_potongan_diminta]" class="form-control form-control-sm input-jumlah" value="1" required></td>
        <td>
            <div class="small fw-bold hasil-info">-</div>
            <div class="small text-gray-500 orientasi-info"></div>
        </td>
        <td><span class="fw-bold plano-info">-</span></td>
        <td><span class="fw-bold subtotal-info">Rp 0</span></td>
        <td class="text-end"><button type="button" class="btn btn-sm btn-outline-danger hapus-item" title="Hapus baris">&times;</button></td>
    </tr>
</template>

@include('partials.upload-bukti')

@push('scripts')
    <script>
        (function () {
            const form = document.getElementById('form-pesanan');
            if (!form) return;

            const panjangPlano = parseFloat(form.dataset.panjangPlano) || 0;
            const lebarPlano = parseFloat(form.dataset.lebarPlano) || 0;
            const hargaSatuan = parseInt(form.dataset.hargaSatuan) || 0;
            const body = document.getElementById('body-item');
            const template = document.getElementById('template-item');
            let index = body.querySelectorAll('.baris-item').length;

            function rupiah(nilai) {
                return 'Rp ' + (nilai || 0).toLocaleString('id-ID');
            }

            function hitungBaris(row) {
                const panjang = parseFloat(row.querySelector('.input-panjang').value) || 0;
                const lebar = parseFloat(row.querySelector('.input-lebar').value) || 0;
                const jumlah = parseInt(row.querySelector('.input-jumlah').value) || 0;

                const hasilInfo = row.querySelector('.hasil-info');
                const orientasiInfo = row.querySelector('.orientasi-info');
                const planoInfo = row.querySelector('.plano-info');
                const subtotalInfo = row.querySelector('.subtotal-info');

                row.dataset.subtotal = 0;
                row.dataset.plano = 0;

                if (panjang <= 0 || lebar <= 0 || jumlah <= 0) {
                    hasilInfo.textContent = '-';
                    orientasiInfo.textContent = '';
                    planoInfo.textContent = '-';
                    subtotalInfo.textContent = rupiah(0);
                    return;
                }

                const muatNormal = panjang <= panjangPlano && lebar <= lebarPlano;
                const muatDiputar = panjang <= lebarPlano && lebar <= panjangPlano;

                if (!muatNormal && !muatDiputar) {
                    hasilInfo.textContent = 'Tidak muat';
                    orientasiInfo.textContent = 'Ukuran melebihi plano';
                    planoInfo.textContent = '-';
                    subtotalInfo.textContent = rupiah(0);
                    return;
                }

                const kapasitasNormal = Math.floor(panjangPlano / panjang) * Math.floor(lebarPlano / lebar);
                const kapasitasDiputar = Math.floor(panjangPlano / lebar) * Math.floor(lebarPlano / panjang);

                let hasil = kapasitasNormal;
                let orientasi = 'Normal';

                if (kapasitasDiputar > kapasitasNormal) {
                    hasil = kapasitasDiputar;
                    orientasi = 'Diputar';
                }

                if (hasil < 1) {
                    hasilInfo.textContent = 'Tidak muat';
                    orientasiInfo.textContent = '';
                    planoInfo.textContent = '-';
                    subtotalInfo.textContent = rupiah(0);
                    return;
                }

                const plano = Math.ceil(jumlah / hasil);
                const subtotal = plano * hargaSatuan;

                row.dataset.subtotal = subtotal;
                row.dataset.plano = plano;
                row.dataset.lembar = jumlah;

                hasilInfo.textContent = hasil + ' lembar';
                orientasiInfo.textContent = orientasi;
                planoInfo.textContent = plano + ' plano';
                subtotalInfo.textContent = rupiah(subtotal);
            }

            function hitungSemua() {
                let totalSubtotal = 0;
                let totalPlano = 0;
                let totalLembar = 0;

                body.querySelectorAll('.baris-item').forEach(function (row) {
                    hitungBaris(row);
                    totalSubtotal += parseInt(row.dataset.subtotal) || 0;
                    totalPlano += parseInt(row.dataset.plano) || 0;
                    totalLembar += parseInt(row.dataset.lembar) || 0;
                });

                document.getElementById('total-harga').textContent = rupiah(totalSubtotal);
                document.getElementById('total-plano').textContent = totalPlano;
                document.getElementById('total-lembar').textContent = totalLembar;
            }

            function pasangEvent(row) {
                row.querySelectorAll('input').forEach(function (input) {
                    input.addEventListener('input', hitungSemua);
                });

                row.querySelector('.hapus-item').addEventListener('click', function () {
                    const semua = body.querySelectorAll('.baris-item');
                    if (semua.length <= 1) {
                        row.querySelectorAll('input').forEach(function (input) { input.value = ''; });
                        row.querySelector('.input-jumlah').value = 1;
                    } else {
                        row.remove();
                    }
                    hitungSemua();
                });
            }

            body.querySelectorAll('.baris-item').forEach(pasangEvent);

            document.getElementById('tambah-item').addEventListener('click', function () {
                const html = template.innerHTML.replaceAll('__INDEX__', index++);
                const wrapper = document.createElement('tbody');
                wrapper.innerHTML = html.trim();
                const row = wrapper.querySelector('tr');
                body.appendChild(row);
                pasangEvent(row);
                hitungSemua();
            });

            const metodeTransfer = document.getElementById('metode-transfer');
            const areaBukti = document.getElementById('area-bukti');

            function aturAreaBukti() {
                if (!areaBukti) return;
                const transfer = document.querySelector('input[name="metode_pembayaran"]:checked');
                areaBukti.style.display = !transfer || transfer.value === 'transfer' ? 'block' : 'none';
            }

            document.querySelectorAll('input[name="metode_pembayaran"]').forEach(function (radio) {
                radio.addEventListener('change', aturAreaBukti);
            });
            aturAreaBukti();
            hitungSemua();
        })();
    </script>
@endpush
