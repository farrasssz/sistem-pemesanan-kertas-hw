<?php

namespace App\Http\Controllers;

use App\Models\DetailPesanan;
use App\Models\JenisKertas;
use App\Models\LogPerubahanPesanan;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class PesananController extends Controller
{
    public function index(Request $request)
    {
        $query = Pesanan::with(['user', 'detail.jenisKertas', 'pembayaran']);

        if ($request->filled('search')) {
            $query->where(function ($sub) use ($request) {
                $sub->where('kode_pesanan', 'like', '%' . $request->search . '%')
                    ->orWhereHas('user', function ($user) use ($request) {
                        $user->where('nama', 'like', '%' . $request->search . '%');
                    });
            });
        }

        if ($request->filled('status') && $request->status !== 'semua') {
            $query->where('status_pesanan', $request->status);
        } elseif ($request->status !== 'semua') {
            $query->whereIn('status_pesanan', Pesanan::STATUS_AKTIF);
        }

        $daftarPesanan = $query->orderBy('nomor_urut')->orderBy('created_at')->paginate(15)->withQueryString();

        return view('admin.pesanan.index', compact('daftarPesanan'));
    }

    public function show(Pesanan $pesanan)
    {
        $pesanan->load(['user', 'detail.jenisKertas', 'pembayaran', 'logPerubahan.user']);

        return view('admin.pesanan.show', compact('pesanan'));
    }

    public function updateStatus(Request $request, Pesanan $pesanan)
    {
        $data = $request->validate([
            'status_pesanan' => 'required|in:' . implode(',', array_keys(Pesanan::STATUS)),
            'catatan_pengelola' => 'nullable|string|max:2000',
        ]);

        $statusLama = $pesanan->status_pesanan;

        if ($statusLama === $data['status_pesanan']) {
            return back()->with('success', 'Status pesanan tidak berubah.');
        }

        DB::transaction(function () use ($pesanan, $data, $statusLama) {
            $pesanan->update([
                'status_pesanan' => $data['status_pesanan'],
                'catatan_pengelola' => $data['catatan_pengelola'] ?? $pesanan->catatan_pengelola,
            ]);

            $this->catatLog(
                $pesanan,
                'Status Berubah',
                'Status dari ' . (Pesanan::STATUS[$statusLama] ?? $statusLama) . ' menjadi ' . (Pesanan::STATUS[$data['status_pesanan']] ?? $data['status_pesanan']) . '.'
            );
        });

        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }

    public function updateNomorUrut(Request $request, Pesanan $pesanan)
    {
        $data = $request->validate([
            'nomor_urut' => 'required|integer|min:1',
            'alasan' => 'required|string|max:255',
        ]);

        $nomorLama = $pesanan->nomor_urut;

        if ((int) $data['nomor_urut'] === (int) $nomorLama) {
            return back()->with('success', 'Nomor urut tidak berubah.');
        }

        DB::transaction(function () use ($pesanan, $data, $nomorLama) {
            $pesanan->update([
                'nomor_urut' => $data['nomor_urut'],
                'catatan_pengelola' => 'Perubahan urutan: ' . $data['alasan'],
            ]);

            $this->catatLog(
                $pesanan,
                'Ubah Urutan Antrean',
                'Nomor urut dari ' . $nomorLama . ' menjadi ' . $data['nomor_urut'] . '. Alasan: ' . $data['alasan']
            );
        });

        return back()->with('success', 'Nomor urut antrean berhasil diperbarui.');
    }

    public function verifikasiPembayaran(Pesanan $pesanan)
    {
        $pembayaran = $pesanan->pembayaran;

        if (! $pembayaran) {
            return back()->withErrors('Data pembayaran tidak ditemukan.');
        }

        if ($pembayaran->metode_pembayaran === 'transfer' && ! $pembayaran->bukti_transfer) {
            return back()->withErrors('Bukti transfer belum diunggah oleh pelanggan.');
        }

        DB::transaction(function () use ($pembayaran, $pesanan) {
            $pembayaran->update([
                'status_pembayaran' => 'lunas',
                'tanggal_bayar' => now(),
            ]);

            $this->catatLog($pesanan, 'Pembayaran Diverifikasi', 'Pembayaran ' . $pembayaran->metode_pembayaran . ' dinyatakan lunas.');
        });

        return back()->with('success', 'Pembayaran berhasil diverifikasi dan dinyatakan lunas.');
    }

    public function createWhatsapp()
    {
        $daftarPelanggan = User::where('role', 'pelanggan')->orderBy('nama')->get();
        $daftarKertas = JenisKertas::where('is_aktif', true)->orderBy('nama_kertas')->get();

        return view('admin.pesanan.create-whatsapp', compact('daftarPelanggan', 'daftarKertas'));
    }

    public function storeWhatsapp(Request $request)
    {
        $data = $request->validate([
            'pelanggan_id' => 'required|exists:users,id',
            'jenis_kertas_id' => 'required|exists:jenis_kertas,id',
            'items' => 'required|array|min:1',
            'items.*.panjang_potong_cm' => 'required|numeric|min:0.1',
            'items.*.lebar_potong_cm' => 'required|numeric|min:0.1',
            'items.*.jumlah_potongan_diminta' => 'required|integer|min:1',
            'metode_pembayaran' => 'required|in:transfer,tunai,teken',
            'catatan_pelanggan' => 'nullable|string|max:2000',
            'catatan_pengelola' => 'nullable|string|max:2000',
        ]);

        $pelanggan = User::where('role', 'pelanggan')->findOrFail($data['pelanggan_id']);
        $kertas = JenisKertas::where('is_aktif', true)->findOrFail($data['jenis_kertas_id']);

        if ($data['metode_pembayaran'] === 'teken' && ! $pelanggan->boleh_teken) {
            throw ValidationException::withMessages([
                'metode_pembayaran' => 'Pelanggan ini belum memiliki hak teken.',
            ]);
        }

        $detailBaru = [];

        foreach ($data['items'] as $item) {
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

            $detailBaru[] = array_merge([
                'jenis_kertas_id' => $kertas->id,
                'panjang_potong_cm' => $item['panjang_potong_cm'],
                'lebar_potong_cm' => $item['lebar_potong_cm'],
                'jumlah_potongan_diminta' => $item['jumlah_potongan_diminta'],
            ], $hitung);
        }

        $total = array_sum(array_column($detailBaru, 'subtotal'));
        $teken = $data['metode_pembayaran'] === 'teken';

        $pesanan = DB::transaction(function () use ($data, $pelanggan, $detailBaru, $total, $teken) {
            $pesanan = Pesanan::create([
                'kode_pesanan' => Pesanan::generateKodePesanan(),
                'user_id' => $pelanggan->id,
                'sumber_pesanan' => 'whatsapp',
                'nomor_urut' => Pesanan::nextNomorUrut(),
                'status_pesanan' => $teken ? 'antre_potong' : 'menunggu_konfirmasi',
                'total_harga' => $total,
                'catatan_pelanggan' => $data['catatan_pelanggan'] ?? null,
                'catatan_pengelola' => $data['catatan_pengelola'] ?? null,
            ]);

            foreach ($detailBaru as $detail) {
                $pesanan->detail()->create($detail);
            }

            Pembayaran::create([
                'pesanan_id' => $pesanan->id,
                'metode_pembayaran' => $data['metode_pembayaran'],
                'status_pembayaran' => $teken ? 'teken_belum_lunas' : 'belum_bayar',
            ]);

            $this->catatLog($pesanan, 'Pesanan Dibuat', 'Pesanan dari WhatsApp dicatat oleh pengelola.');

            return $pesanan;
        });

        return redirect()->route('pengelola.pesanan.show', $pesanan)
            ->with('success', 'Pesanan WhatsApp berhasil dicatat.');
    }

    public function quickStorePelanggan(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'no_wa' => 'required|string|max:20',
            'email' => 'required|email|unique:users,email',
        ]);

        User::create([
            'nama' => $data['nama'],
            'no_wa' => $data['no_wa'],
            'email' => $data['email'],
            'password' => Hash::make('password'),
            'role' => 'pelanggan',
            'boleh_teken' => false,
        ]);

        return redirect()->route('pengelola.pesanan.create-whatsapp')
            ->with('success', 'Pelanggan baru berhasil didaftarkan dengan password awal: password');
    }

    public function cetak(Pesanan $pesanan)
    {
        $pesanan->load(['user', 'detail.jenisKertas', 'pembayaran']);

        return view('admin.pesanan.cetak', compact('pesanan'));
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
}
