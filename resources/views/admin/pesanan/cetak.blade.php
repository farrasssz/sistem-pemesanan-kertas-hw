<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lembar Kerja Potong {{ $pesanan->kode_pesanan }}</title>
    <style>
        @page { size: A4; margin: 12mm; }
        * { box-sizing: border-box; }
        body { font-family: Arial, Helvetica, sans-serif; color: #111827; font-size: 12px; margin: 0; }
        .toolbar { margin-bottom: 16px; }
        .toolbar button { padding: 8px 16px; background: #1d4ed8; color: #fff; border: 0; border-radius: 4px; cursor: pointer; }
        .sheet { border: 1px solid #111827; padding: 16px; }
        h1 { font-size: 20px; margin: 0 0 4px; }
        .sub { color: #4b5563; margin-bottom: 14px; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 6px 24px; margin-bottom: 14px; }
        .label { color: #4b5563; }
        .value { font-weight: 700; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { border: 1px solid #9ca3af; padding: 6px 8px; text-align: left; vertical-align: top; }
        th { background: #f3f4f6; font-size: 11px; text-transform: uppercase; }
        tfoot th { text-align: right; }
        .note { margin-top: 14px; font-size: 11px; color: #374151; }
        .sign { display: flex; justify-content: space-between; margin-top: 40px; }
        .sign div { width: 40%; border-top: 1px solid #111827; padding-top: 6px; text-align: center; }
        @media print {
            .toolbar { display: none; }
            .sheet { border: 0; padding: 0; }
            body { font-size: 11px; }
        }
    </style>
</head>

<body>
    <div class="toolbar">
        <button onclick="window.print()">Cetak Lembar Potong</button>
        <a href="{{ route('pengelola.pesanan.show', $pesanan) }}">Kembali ke Detail</a>
    </div>

    <div class="sheet">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;">
            <div>
                <h1>HW Kertas</h1>
                <div class="sub">Lembar Kerja Potong Kertas</div>
            </div>
            <div style="text-align:right;">
                <div class="label">Kode Pesanan</div>
                <div class="value" style="font-size:16px;">{{ $pesanan->kode_pesanan }}</div>
            </div>
        </div>

        <div class="grid">
            <div><span class="label">Nama Pelanggan:</span> <span class="value">{{ $pesanan->user->nama }}</span></div>
            <div><span class="label">No. WhatsApp:</span> <span class="value">{{ $pesanan->user->no_wa ?: '-' }}</span></div>
            <div><span class="label">Nomor Urut:</span> <span class="value">#{{ $pesanan->nomor_urut }}</span></div>
            <div><span class="label">Status Pesanan:</span> <span class="value">{{ $pesanan->labelStatus() }}</span></div>
            <div><span class="label">Tanggal Pesanan:</span> <span class="value">{{ $pesanan->created_at->format('d/m/Y H:i') }}</span></div>
            <div><span class="label">Sumber:</span> <span class="value">{{ $pesanan->sumber_pesanan === 'whatsapp' ? 'WhatsApp' : 'Web' }}</span></div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Jenis Kertas</th>
                    <th>Ukuran Plano</th>
                    <th>Ukuran Potong</th>
                    <th>Orientasi</th>
                    <th>Jumlah Diminta</th>
                    <th>Hasil / Plano</th>
                    <th>Jumlah Plano Diambil</th>
                    <th>Total Lembar Hasil Potong</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($pesanan->detail as $detail)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $detail->jenisKertas->nama_kertas }} @if ($detail->jenisKertas->gramatur)<br><small>{{ $detail->jenisKertas->gramatur }}</small>@endif</td>
                        <td>{{ number_format($detail->jenisKertas->panjang_plano_cm, 0, ',', '.') }} &times; {{ number_format($detail->jenisKertas->lebar_plano_cm, 0, ',', '.') }} cm</td>
                        <td>{{ number_format($detail->panjang_potong_cm, 2, ',', '.') }} &times; {{ number_format($detail->lebar_potong_cm, 2, ',', '.') }} cm</td>
                        <td><strong>{{ $detail->labelOrientasi() }}</strong></td>
                        <td>{{ $detail->jumlah_potongan_diminta }} lembar</td>
                        <td>{{ $detail->hasil_per_plano }} lembar</td>
                        <td><strong>{{ $detail->jumlah_plano_dipakai }}</strong> plano</td>
                        <td><strong>{{ $detail->jumlah_potongan_diminta }}</strong> lembar</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="7">Total</th>
                    <th>{{ $pesanan->totalPlano() }} plano</th>
                    <th>{{ $pesanan->totalLembar() }} lembar</th>
                </tr>
            </tfoot>
        </table>

        @if ($pesanan->catatan_pelanggan)
            <div class="note"><strong>Catatan Pelanggan:</strong> {{ $pesanan->catatan_pelanggan }}</div>
        @endif
        @if ($pesanan->catatan_pengelola)
            <div class="note"><strong>Catatan Pengelola:</strong> {{ $pesanan->catatan_pengelola }}</div>
        @endif

        <div class="note">
            Periksa kembali orientasi potong sebelum memotong. Lembar ini dicetak pada {{ now()->format('d/m/Y H:i') }}.
        </div>

        <div class="sign">
            <div>Operator Potong</div>
            <div>Pengelola</div>
        </div>
    </div>
</body>

</html>
