<?php

namespace App\Http\Controllers;

use App\Models\DetailPesanan;
use App\Models\JenisKertas;
use App\Models\LogPerubahanPesanan;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class PesananPelangganController extends Controller
{
    public function index()
    {
        $daftarPesanan = Pesanan::with(['detail.jenisKertas', 'pembayaran'])
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('pelanggan.pesanan.index', compact('daftarPesanan'));
    }

    public function create(JenisKertas $jenisKertas)
    {
        abort_unless($jenisKertas->is_aktif, 404);

        return view('pelanggan.pesanan.create', compact('jenisKertas'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'jenis_kertas_id' => 'required|exists:jenis_kertas,id',
            'items' => 'required|array|min:1',
            'items.*.panjang_potong_cm' => 'required|numeric|min:0.1',
            'items.*.lebar_potong_cm' => 'required|numeric|min:0.1',
            'items.*.jumlah_potongan_diminta' => 'required|integer|min:1',
            'metode_pembayaran' => 'required|in:transfer,tunai,teken',
            'bukti_transfer' => $this->aturanBuktiTransfer(),
            'catatan_pelanggan' => 'nullable|string|max:2000',
        ], $this->pesanValidasiBukti());

        if ($data['metode_pembayaran'] === 'teken' && ! $request->user()->boleh_teken) {
            throw ValidationException::withMessages([
                'metode_pembayaran' => 'Metode teken hanya tersedia untuk pelanggan yang diizinkan.',
            ]);
        }

        $kertas = JenisKertas::where('is_aktif', true)->findOrFail($data['jenis_kertas_id']);

        $pesanan = $this->buatPesanan(
            $request->user(),
            $kertas,
            $data['items'],
            $data['metode_pembayaran'],
            'web',
            $data['catatan_pelanggan'] ?? null,
            $request->file('bukti_transfer')
        );

        return redirect()->route('pelanggan.pesanan.show', $pesanan)
            ->with('success', 'Pesanan ' . $pesanan->kode_pesanan . ' berhasil dibuat.');
    }

    public function show(Pesanan $pesanan)
    {
        $this->pastikanMilik($pesanan);

        $pesanan->load(['detail.jenisKertas', 'pembayaran', 'logPerubahan.user']);

        return view('pelanggan.pesanan.show', compact('pesanan'));
    }

    public function edit(Pesanan $pesanan)
    {
        $this->pastikanMilik($pesanan);

        if (! $pesanan->bisaDiubahPelanggan()) {
            return redirect()->route('pelanggan.pesanan.show', $pesanan)
                ->withErrors('Pesanan sudah diproses dan tidak dapat diubah.');
        }

        $pesanan->load('detail.jenisKertas');
        $jenisKertas = $pesanan->detail->first()->jenisKertas;

        return view('pelanggan.pesanan.edit', compact('pesanan', 'jenisKertas'));
    }

    public function update(Request $request, Pesanan $pesanan)
    {
        $this->pastikanMilik($pesanan);

        if (! $pesanan->bisaDiubahPelanggan()) {
            return redirect()->route('pelanggan.pesanan.show', $pesanan)
                ->withErrors('Pesanan sudah diproses dan tidak dapat diubah.');
        }

        $data = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.panjang_potong_cm' => 'required|numeric|min:0.1',
            'items.*.lebar_potong_cm' => 'required|numeric|min:0.1',
            'items.*.jumlah_potongan_diminta' => 'required|integer|min:1',
            'catatan_pelanggan' => 'nullable|string|max:2000',
        ]);

        $pesanan->load('detail.jenisKertas');
        $kertas = $pesanan->detail->first()->jenisKertas;
        $detailBaru = $this->hitungDetail($kertas, $data['items']);
        $totalBaru = array_sum(array_column($detailBaru, 'subtotal'));
        $ringkasanLama = $this->ringkasanDetail($pesanan->detail);
        $ringkasanBaru = $this->ringkasanDetailCollect($detailBaru, $kertas);

        DB::transaction(function () use ($pesanan, $detailBaru, $totalBaru, $data, $ringkasanLama, $ringkasanBaru) {
            $pesanan->detail()->delete();

            foreach ($detailBaru as $detail) {
                $pesanan->detail()->create($detail);
            }

            $pesanan->update([
                'total_harga' => $totalBaru,
                'catatan_pelanggan' => $data['catatan_pelanggan'] ?? null,
            ]);

            $this->catatLog($pesanan, 'Ubah Ukuran/Jumlah', "Dari: {$ringkasanLama}. Menjadi: {$ringkasanBaru}.");
        });

        return redirect()->route('pelanggan.pesanan.show', $pesanan)
            ->with('success', 'Pesanan berhasil diperbarui.');
    }

    public function batal(Pesanan $pesanan)
    {
        $this->pastikanMilik($pesanan);

        if (! $pesanan->bisaDiubahPelanggan()) {
            return redirect()->route('pelanggan.pesanan.show', $pesanan)
                ->withErrors('Pesanan sudah diproses dan tidak dapat dibatalkan.');
        }

        DB::transaction(function () use ($pesanan) {
            $pesanan->update(['status_pesanan' => 'dibatalkan']);
            $this->catatLog($pesanan, 'Pesanan Dibatalkan', 'Pesanan dibatalkan oleh pelanggan.');
        });

        return redirect()->route('pelanggan.pesanan.show', $pesanan)
            ->with('success', 'Pesanan berhasil dibatalkan.');
    }

    public function pesanUlang(Pesanan $pesanan)
    {
        $this->pastikanMilik($pesanan);

        if (! $pesanan->sudahFinal()) {
            return redirect()->route('pelanggan.pesanan.show', $pesanan)
                ->withErrors('Pesan ulang hanya tersedia untuk pesanan selesai atau dibatalkan.');
        }

        $pesanan->load('detail.jenisKertas');
        $detailBaru = [];

        foreach ($pesanan->detail as $detail) {
            $hitung = DetailPesanan::hitungDariKertas(
                $detail->jenisKertas,
                (float) $detail->panjang_potong_cm,
                (float) $detail->lebar_potong_cm,
                (int) $detail->jumlah_potongan_diminta
            );

            if (! $hitung) {
                continue;
            }

            $detailBaru[] = array_merge([
                'jenis_kertas_id' => $detail->jenis_kertas_id,
                'panjang_potong_cm' => $detail->panjang_potong_cm,
                'lebar_potong_cm' => $detail->lebar_potong_cm,
                'jumlah_potongan_diminta' => $detail->jumlah_potongan_diminta,
            ], $hitung);
        }

        if (empty($detailBaru)) {
            return redirect()->route('pelanggan.pesanan.show', $pesanan)
                ->withErrors('Item pesanan lama tidak dapat dihitung ulang.');
        }

        $metode = $pesanan->pembayaran?->metode_pembayaran ?? 'transfer';

        if ($metode === 'teken' && ! auth()->user()->boleh_teken) {
            $metode = 'transfer';
        }

        $total = array_sum(array_column($detailBaru, 'subtotal'));

        $baru = DB::transaction(function () use ($pesanan, $detailBaru, $total, $metode) {
            $baru = Pesanan::create([
                'kode_pesanan' => Pesanan::generateKodePesanan(),
                'user_id' => auth()->id(),
                'sumber_pesanan' => 'web',
                'nomor_urut' => Pesanan::nextNomorUrut(),
                'status_pesanan' => $metode === 'teken' ? 'antre_potong' : 'menunggu_konfirmasi',
                'total_harga' => $total,
                'catatan_pelanggan' => $pesanan->catatan_pelanggan,
            ]);

            foreach ($detailBaru as $detail) {
                $baru->detail()->create($detail);
            }

            Pembayaran::create([
                'pesanan_id' => $baru->id,
                'metode_pembayaran' => $metode,
                'status_pembayaran' => $metode === 'teken' ? 'teken_belum_lunas' : 'belum_bayar',
            ]);

            $this->catatLog($baru, 'Pesanan Dibuat', 'Pesan ulang dari pesanan ' . $pesanan->kode_pesanan . '.');

            return $baru;
        });

        return redirect()->route('pelanggan.pesanan.show', $baru)
            ->with('success', 'Pesanan baru berhasil dibuat dari pesanan ' . $pesanan->kode_pesanan . '.');
    }

    public function uploadBukti(Request $request, Pesanan $pesanan)
    {
        $this->pastikanMilik($pesanan);

        $request->validate([
            'bukti_transfer' => $this->aturanBuktiTransfer(true),
        ], $this->pesanValidasiBukti());

        $pembayaran = $pesanan->pembayaran;

        if (! $pembayaran || $pembayaran->metode_pembayaran !== 'transfer') {
            return redirect()->route('pelanggan.pesanan.show', $pesanan)
                ->withErrors('Unggah bukti transfer hanya tersedia untuk metode transfer.');
        }

        if ($pembayaran->status_pembayaran === 'lunas') {
            return redirect()->route('pelanggan.pesanan.show', $pesanan)
                ->withErrors('Pembayaran pesanan ini sudah lunas.');
        }

        $path = $request->file('bukti_transfer')->store('bukti_transfer', 'public');

        $pembayaran->update([
            'bukti_transfer' => $path,
            'status_pembayaran' => 'menunggu_verifikasi',
        ]);

        $this->catatLog($pesanan, 'Bukti Transfer Diunggah', 'Pelanggan mengunggah bukti transfer untuk diverifikasi.');

        return redirect()->route('pelanggan.pesanan.show', $pesanan)
            ->with('success', 'Bukti transfer berhasil diunggah. Menunggu verifikasi pengelola.');
    }

    private function buatPesanan(
        User $user,
        JenisKertas $kertas,
        array $items,
        string $metode,
        string $sumber,
        ?string $catatan,
        ?UploadedFile $bukti = null
    ): Pesanan {
        $detailBaru = $this->hitungDetail($kertas, $items);
        $total = array_sum(array_column($detailBaru, 'subtotal'));
        $buktiPath = $bukti ? $bukti->store('bukti_transfer', 'public') : null;
        $metodeTeken = $metode === 'teken';

        return DB::transaction(function () use ($user, $metode, $sumber, $catatan, $detailBaru, $total, $metodeTeken, $buktiPath) {
            $pesanan = Pesanan::create([
                'kode_pesanan' => Pesanan::generateKodePesanan(),
                'user_id' => $user->id,
                'sumber_pesanan' => $sumber,
                'nomor_urut' => Pesanan::nextNomorUrut(),
                'status_pesanan' => $metodeTeken ? 'antre_potong' : 'menunggu_konfirmasi',
                'total_harga' => $total,
                'catatan_pelanggan' => $catatan,
            ]);

            foreach ($detailBaru as $detail) {
                $pesanan->detail()->create($detail);
            }

            $statusBayar = match (true) {
                $metodeTeken => 'teken_belum_lunas',
                $buktiPath !== null => 'menunggu_verifikasi',
                default => 'belum_bayar',
            };

            Pembayaran::create([
                'pesanan_id' => $pesanan->id,
                'metode_pembayaran' => $metode,
                'status_pembayaran' => $statusBayar,
                'bukti_transfer' => $buktiPath,
                'tanggal_bayar' => $buktiPath !== null ? now() : null,
            ]);

            $this->catatLog($pesanan, 'Pesanan Dibuat', 'Pesanan dibuat melalui ' . $sumber . ' dengan metode pembayaran ' . $metode . '.');

            return $pesanan;
        });
    }

    private function hitungDetail(JenisKertas $kertas, array $items): array
    {
        $hasil = [];

        foreach ($items as $item) {
            $hitung = DetailPesanan::hitungDariKertas(
                $kertas,
                (float) $item['panjang_potong_cm'],
                (float) $item['lebar_potong_cm'],
                (int) $item['jumlah_potongan_diminta']
            );

            if (! $hitung) {
                throw ValidationException::withMessages([
                    'items' => 'Ukuran potong melebihi ukuran kertas plano yang dipilih.',
                ]);
            }

            $hasil[] = array_merge([
                'jenis_kertas_id' => $kertas->id,
                'panjang_potong_cm' => $item['panjang_potong_cm'],
                'lebar_potong_cm' => $item['lebar_potong_cm'],
                'jumlah_potongan_diminta' => $item['jumlah_potongan_diminta'],
            ], $hitung);
        }

        return $hasil;
    }

    private function pastikanMilik(Pesanan $pesanan): void
    {
        abort_unless((int) $pesanan->user_id === (int) auth()->id(), 403);
    }

    private function catatLog(Pesanan $pesanan, string $aksi, string $keterangan): void
    {
        LogPerubahanPesanan::create([
            'pesanan_id' => $pesanan->id,
            'user_id' => auth()->id(),
            'aksi' => $aksi,
            'keterangan' => $keterangan,
        ]);
    }

    private function ringkasanDetail($detail): string
    {
        return $detail->map(function ($item) {
            return $item->jenisKertas->nama_kertas . ' ' . $item->panjang_potong_cm . 'x' . $item->lebar_potong_cm . ' cm (' . $item->jumlah_potongan_diminta . ' lembar)';
        })->implode('; ');
    }

    private function ringkasanDetailCollect(array $detail, JenisKertas $kertas): string
    {
        return collect($detail)->map(function ($item) use ($kertas) {
            return $kertas->nama_kertas . ' ' . $item['panjang_potong_cm'] . 'x' . $item['lebar_potong_cm'] . ' cm (' . $item['jumlah_potongan_diminta'] . ' lembar)';
        })->implode('; ');
    }

    private function aturanBuktiTransfer(bool $wajib = false): array
    {
        return [
            $wajib ? 'required' : 'nullable',
            'file',
            'max:2048',
            function (string $attribute, $value, Closure $fail) {
                if (! $value instanceof UploadedFile || ! $value->isValid()) {
                    $fail('File gagal diunggah. Pastikan ukuran file maksimal 2 MB.');

                    return;
                }

                $mime = $value->getMimeType();
                $infoGambar = @getimagesize($value->getRealPath());
                $tipeGambar = $infoGambar[2] ?? null;

                $mimeDiizinkan = ['image/jpeg', 'image/png', 'image/pjpeg', 'image/x-png'];
                $tipeDiizinkan = [IMAGETYPE_JPEG, IMAGETYPE_PNG];

                if (! in_array($mime, $mimeDiizinkan, true) && ! in_array($tipeGambar, $tipeDiizinkan, true)) {
                    Log::warning('Bukti transfer ditolak', [
                        'nama_file' => $value->getClientOriginalName(),
                        'ekstensi' => $value->getClientOriginalExtension(),
                        'mime_terdeteksi' => $mime,
                        'tipe_gambar_terdeteksi' => $tipeGambar,
                        'ukuran_byte' => $value->getSize(),
                    ]);

                    $fail('File "' . $value->getClientOriginalName() . '" terdeteksi sebagai ' . ($mime ?: 'tipe tidak dikenal') . '. Gunakan file JPG, JPEG, atau PNG asli (bukan hasil rename dari format lain).');
                }
            },
        ];
    }

    private function pesanValidasiBukti(): array
    {
        return [
            'bukti_transfer.required' => 'Pilih file bukti transfer terlebih dahulu.',
            'bukti_transfer.file' => 'Bukti transfer harus berupa file yang valid.',
            'bukti_transfer.max' => 'Ukuran bukti transfer maksimal 2 MB. Silakan kompres gambar terlebih dahulu.',
        ];
    }
}
