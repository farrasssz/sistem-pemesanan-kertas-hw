@extends('layouts.admin.app')

@section('title', 'Input Pesanan WhatsApp - HW Kertas')

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap py-4">
        <div class="mb-3 mb-md-0">
            <h1 class="h4 mb-1">Input Pesanan dari WhatsApp</h1>
            <p class="mb-0 text-gray-600">Catat pesanan yang masuk via WhatsApp ke akun pelanggan terdaftar.</p>
        </div>
        <a href="{{ route('pengelola.pesanan.index') }}" class="btn btn-outline-gray-500">Kembali ke Antrean</a>
    </div>

    <form method="POST" action="{{ route('pengelola.pesanan.store-whatsapp') }}" id="form-wa">
        @csrf

        <div class="row">
            <div class="col-lg-8">
                <div class="card border-0 shadow mb-4">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h2 class="h6 mb-0">Pelanggan &amp; Kertas</h2>
                        <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalPelangganBaru">
                            + Daftarkan Pelanggan Baru
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="pelanggan_id" class="form-label">Pelanggan <span class="text-danger">*</span></label>
                                <select name="pelanggan_id" id="pelanggan_id" class="form-select" required>
                                    <option value="">-- Pilih Pelanggan --</option>
                                    @foreach ($daftarPelanggan as $pelanggan)
                                        <option value="{{ $pelanggan->id }}" data-teken="{{ $pelanggan->boleh_teken ? '1' : '0' }}"
                                            {{ (string) old('pelanggan_id') === (string) $pelanggan->id ? 'selected' : '' }}>
                                            {{ $pelanggan->nama }} &mdash; {{ $pelanggan->no_wa ?: 'tanpa WA' }}
                                            {{ $pelanggan->boleh_teken ? '[Bisa Teken]' : '' }}
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-gray-600">Belum terdaftar? Gunakan tombol daftar cepat di atas.</small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="jenis_kertas_id" class="form-label">Jenis Kertas <span class="text-danger">*</span></label>
                                <select name="jenis_kertas_id" id="jenis_kertas_id" class="form-select" required>
                                    <option value="">-- Pilih Kertas --</option>
                                    @foreach ($daftarKertas as $kertas)
                                        <option value="{{ $kertas->id }}" data-panjang="{{ $kertas->panjang_plano_cm }}"
                                            data-lebar="{{ $kertas->lebar_plano_cm }}" data-harga="{{ $kertas->harga_satuan_plano }}"
                                            data-nama="{{ $kertas->nama_kertas }}"
                                            {{ (string) old('jenis_kertas_id') === (string) $kertas->id ? 'selected' : '' }}>
                                            {{ $kertas->nama_kertas }} ({{ number_format($kertas->panjang_plano_cm, 0, ',', '.') }} &times; {{ number_format($kertas->lebar_plano_cm, 0, ',', '.') }} cm) &mdash; Rp {{ number_format($kertas->harga_per_plano, 0, ',', '.') }}/plano
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="alert alert-light border small mb-0" id="info-kertas">
                            Pilih jenis kertas untuk melihat ukuran plano dan harga satuan.
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow mb-4">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h2 class="h6 mb-0">Ukuran Potong</h2>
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
                                        <th class="border-0">Plano</th>
                                        <th class="border-0">Subtotal</th>
                                        <th class="border-0"></th>
                                    </tr>
                                </thead>
                                <tbody id="body-item">
                                    <tr class="baris-item">
                                        <td><input type="number" step="0.01" min="0.1" name="items[0][panjang_potong_cm]" class="form-control form-control-sm input-panjang" required></td>
                                        <td><input type="number" step="0.01" min="0.1" name="items[0][lebar_potong_cm]" class="form-control form-control-sm input-lebar" required></td>
                                        <td><input type="number" min="1" name="items[0][jumlah_potongan_diminta]" class="form-control form-control-sm input-jumlah" value="1" required></td>
                                        <td>
                                            <div class="small fw-bold hasil-info">-</div>
                                            <div class="small text-gray-500 orientasi-info"></div>
                                        </td>
                                        <td><span class="fw-bold plano-info">-</span></td>
                                        <td><span class="fw-bold subtotal-info">Rp 0</span></td>
                                        <td class="text-end"><button type="button" class="btn btn-sm btn-outline-danger hapus-item">&times;</button></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer bg-white">
                        <div class="row text-end small">
                            <div class="col-md-4 mb-2 mb-md-0"><span class="text-gray-600">Total Lembar:</span> <span class="fw-bold" id="total-lembar">0</span></div>
                            <div class="col-md-4 mb-2 mb-md-0"><span class="text-gray-600">Total Plano:</span> <span class="fw-bold" id="total-plano">0</span></div>
                            <div class="col-md-4"><span class="text-gray-600">Estimasi Total:</span> <span class="h5 text-primary ms-1" id="total-harga">Rp 0</span></div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between mb-4">
                    <a href="{{ route('pengelola.pesanan.index') }}" class="btn btn-outline-gray-500">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan Pesanan WhatsApp</button>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow mb-4">
                    <div class="card-header bg-white"><h2 class="h6 mb-0">Pembayaran</h2></div>
                    <div class="card-body">
                        <label for="metode_pembayaran" class="form-label">Metode Pembayaran <span class="text-danger">*</span></label>
                        <select name="metode_pembayaran" id="metode_pembayaran" class="form-select" required>
                            <option value="transfer" {{ old('metode_pembayaran', 'transfer') === 'transfer' ? 'selected' : '' }}>Transfer</option>
                            <option value="tunai" {{ old('metode_pembayaran') === 'tunai' ? 'selected' : '' }}>Tunai</option>
                            <option value="teken" {{ old('metode_pembayaran') === 'teken' ? 'selected' : '' }}>Teken</option>
                        </select>
                        <small class="text-gray-600">Pilihan teken akan ditolak jika pelanggan belum memiliki hak teken.</small>
                        <div id="info-teken" class="alert alert-warning small mt-3 mb-0 d-none">
                            Pelanggan yang dipilih belum memiliki hak teken.
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow mb-4">
                    <div class="card-header bg-white"><h2 class="h6 mb-0">Catatan</h2></div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="catatan_pelanggan" class="form-label">Catatan Pelanggan</label>
                            <textarea name="catatan_pelanggan" id="catatan_pelanggan" rows="2" class="form-control">{{ old('catatan_pelanggan') }}</textarea>
                        </div>
                        <div class="mb-0">
                            <label for="catatan_pengelola" class="form-label">Catatan Pengelola</label>
                            <textarea name="catatan_pengelola" id="catatan_pengelola" rows="2" class="form-control" placeholder="Contoh: pesanan via WA, diambil Jumat.">{{ old('catatan_pengelola') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <div class="modal fade" id="modalPelangganBaru" tabindex="-1" aria-labelledby="modalPelangganBaruLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="{{ route('pengelola.pesanan.quick-store-pelanggan') }}">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalPelangganBaruLabel">Daftarkan Pelanggan Baru</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="modal_nama" class="form-label">Nama</label>
                            <input type="text" name="nama" id="modal_nama" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="modal_no_wa" class="form-label">No. WhatsApp</label>
                            <input type="text" name="no_wa" id="modal_no_wa" class="form-control" placeholder="628xxxxxxxxxx" required>
                        </div>
                        <div class="mb-0">
                            <label for="modal_email" class="form-label">Email</label>
                            <input type="email" name="email" id="modal_email" class="form-control" required>
                        </div>
                        <small class="text-gray-600 d-block mt-2">Password awal akun: <strong>password</strong></small>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-gray-500" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Daftarkan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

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
            <td class="text-end"><button type="button" class="btn btn-sm btn-outline-danger hapus-item">&times;</button></td>
        </tr>
    </template>
@endsection

@push('scripts')
    <script>
        (function () {
            const form = document.getElementById('form-wa');
            if (!form) return;

            const body = document.getElementById('body-item');
            const template = document.getElementById('template-item');
            const selectKertas = document.getElementById('jenis_kertas_id');
            const infoKertas = document.getElementById('info-kertas');
            const selectPelanggan = document.getElementById('pelanggan_id');
            const selectMetode = document.getElementById('metode_pembayaran');
            const infoTeken = document.getElementById('info-teken');

            let panjangPlano = 0;
            let lebarPlano = 0;
            let hargaSatuan = 0;
            let index = 1;

            function rupiah(nilai) {
                return 'Rp ' + (nilai || 0).toLocaleString('id-ID');
            }

            function perbaruiKertas() {
                const option = selectKertas.options[selectKertas.selectedIndex];
                panjangPlano = parseFloat(option.dataset.panjang) || 0;
                lebarPlano = parseFloat(option.dataset.lebar) || 0;
                hargaSatuan = parseInt(option.dataset.harga) || 0;

                if (panjangPlano > 0) {
                    infoKertas.innerHTML = '<strong>' + option.dataset.nama + '</strong> &mdash; Plano ' +
                        panjangPlano.toLocaleString('id-ID') + ' &times; ' + lebarPlano.toLocaleString('id-ID') +
                        ' cm, harga satuan <strong>' + rupiah(hargaSatuan) + '</strong> per plano.';
                } else {
                    infoKertas.textContent = 'Pilih jenis kertas untuk melihat ukuran plano dan harga satuan.';
                }

                hitungSemua();
            }

            function perbaruiTeken() {
                const option = selectPelanggan.options[selectPelanggan.selectedIndex];
                const boleh = option && option.dataset.teken === '1';

                if (selectMetode.value === 'teken' && !boleh) {
                    selectMetode.value = 'transfer';
                }

                infoTeken.classList.toggle('d-none', boleh || !selectPelanggan.value);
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
                row.dataset.lembar = 0;

                if (panjang <= 0 || lebar <= 0 || jumlah <= 0 || panjangPlano <= 0) {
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
                    orientasiInfo.textContent = 'Melebihi plano';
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

            selectKertas.addEventListener('change', perbaruiKertas);
            selectPelanggan.addEventListener('change', perbaruiTeken);
            selectMetode.addEventListener('change', perbaruiTeken);

            perbaruiKertas();
            perbaruiTeken();
        })();
    </script>
@endpush
