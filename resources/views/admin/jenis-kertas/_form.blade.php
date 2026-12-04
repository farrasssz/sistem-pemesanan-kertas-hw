@php
    $item = $jenisKertas ?? null;
    $isEdit = (bool) $item;
@endphp

<form method="POST" action="{{ $isEdit ? route('pengelola.jenis-kertas.update', $item) : route('pengelola.jenis-kertas.store') }}"
    enctype="multipart/form-data">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow mb-4">
                <div class="card-body">
                    <div class="mb-3">
                        <label for="nama_kertas" class="form-label">Nama Kertas <span class="text-danger">*</span></label>
                        <input type="text" name="nama_kertas" id="nama_kertas" class="form-control"
                            value="{{ old('nama_kertas', $item->nama_kertas ?? '') }}" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="gramatur" class="form-label">Gramatur</label>
                            <input type="text" name="gramatur" id="gramatur" class="form-control"
                                placeholder="Contoh: 250 gsm" value="{{ old('gramatur', $item->gramatur ?? '') }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="gambar" class="form-label">Foto Produk</label>
                            <input type="file" name="gambar" id="gambar" class="form-control" accept=".jpg,.jpeg,.png">
                            <small class="text-gray-600">JPG, JPEG, PNG maksimal 2 MB.</small>
                            @if ($isEdit && $item->gambar)
                                <div class="mt-2">
                                    <img src="{{ $item->gambar_url }}" alt="{{ $item->nama_kertas }}" class="rounded border" style="height:110px;object-fit:cover;">
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" id="deskripsi" rows="4" class="form-control"
                            placeholder="Karakteristik dan kegunaan kertas untuk etalase pelanggan.">{{ old('deskripsi', $item->deskripsi ?? '') }}</textarea>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow mb-4">
                <div class="card-header bg-white">
                    <h2 class="h6 mb-0">Ukuran &amp; Harga</h2>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="panjang_plano_cm" class="form-label">Panjang Plano (cm) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="1" name="panjang_plano_cm" id="panjang_plano_cm" class="form-control"
                                value="{{ old('panjang_plano_cm', $item->panjang_plano_cm ?? 100) }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="lebar_plano_cm" class="form-label">Lebar Plano (cm) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="1" name="lebar_plano_cm" id="lebar_plano_cm" class="form-control"
                                value="{{ old('lebar_plano_cm', $item->lebar_plano_cm ?? 65) }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="harga_per_plano" class="form-label">Harga per Plano (Rp) <span class="text-danger">*</span></label>
                            <input type="number" min="0" name="harga_per_plano" id="harga_per_plano" class="form-control"
                                value="{{ old('harga_per_plano', $item->harga_per_plano ?? 0) }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="biaya_potong_per_plano" class="form-label">Biaya Potong per Plano (Rp)</label>
                            <input type="number" min="0" name="biaya_potong_per_plano" id="biaya_potong_per_plano" class="form-control"
                                value="{{ old('biaya_potong_per_plano', $item->biaya_potong_per_plano ?? 0) }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="stok_plano" class="form-label">Stok Plano <span class="text-danger">*</span></label>
                            <input type="number" min="0" name="stok_plano" id="stok_plano" class="form-control"
                                value="{{ old('stok_plano', $item->stok_plano ?? 100) }}" required>
                        </div>
                        <div class="col-md-6 mb-3 d-flex align-items-end">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_aktif" value="1" id="is_aktif"
                                    {{ old('is_aktif', $item->is_aktif ?? true) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_aktif">Tampilkan di etalase</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-between mb-4">
                <a href="{{ route('pengelola.jenis-kertas.index') }}" class="btn btn-outline-gray-500">Kembali</a>
                <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Tambah Jenis Kertas' }}</button>
            </div>
        </div>
    </div>
</form>
