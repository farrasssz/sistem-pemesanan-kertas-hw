<?php

namespace Tests\Feature;

use App\Models\JenisKertas;
use App\Models\Pesanan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PemesananTest extends TestCase
{
    use RefreshDatabase;

    private function kertas(): JenisKertas
    {
        return JenisKertas::create([
            'nama_kertas' => 'Duplek',
            'gramatur' => '250 gsm',
            'deskripsi' => 'Kertas uji.',
            'panjang_plano_cm' => 100,
            'lebar_plano_cm' => 65,
            'harga_per_plano' => 6500,
            'biaya_potong_per_plano' => 0,
            'stok_plano' => 100,
            'is_aktif' => true,
        ]);
    }

    public function test_pelanggan_dapat_membuat_pesanan_dan_perhitungan_tersimpan(): void
    {
        $user = User::factory()->create();
        $kertas = $this->kertas();

        $response = $this->actingAs($user)->post(route('pelanggan.pesanan.store'), [
            'jenis_kertas_id' => $kertas->id,
            'items' => [
                [
                    'panjang_potong_cm' => 50,
                    'lebar_potong_cm' => 30,
                    'jumlah_potongan_diminta' => 10,
                ],
            ],
            'metode_pembayaran' => 'transfer',
        ]);

        $pesanan = Pesanan::first();

        $this->assertNotNull($pesanan);
        $response->assertRedirect(route('pelanggan.pesanan.show', $pesanan));
        $this->assertSame(19500, $pesanan->total_harga);
        $this->assertDatabaseHas('detail_pesanan', [
            'pesanan_id' => $pesanan->id,
            'orientasi_potong' => 'normal',
            'hasil_per_plano' => 4,
            'jumlah_plano_dipakai' => 3,
            'subtotal' => 19500,
        ]);
        $this->assertDatabaseHas('pembayaran', [
            'pesanan_id' => $pesanan->id,
            'metode_pembayaran' => 'transfer',
            'status_pembayaran' => 'belum_bayar',
        ]);
    }

    public function test_teken_ditolak_untuk_pelanggan_tanpa_hak_teken(): void
    {
        $user = User::factory()->create(['boleh_teken' => false]);
        $kertas = $this->kertas();

        $response = $this->actingAs($user)->post(route('pelanggan.pesanan.store'), [
            'jenis_kertas_id' => $kertas->id,
            'items' => [
                [
                    'panjang_potong_cm' => 50,
                    'lebar_potong_cm' => 30,
                    'jumlah_potongan_diminta' => 10,
                ],
            ],
            'metode_pembayaran' => 'teken',
        ]);

        $response->assertSessionHasErrors('metode_pembayaran');
        $this->assertDatabaseCount('pesanan', 0);
    }

    public function test_pesanan_teken_langsung_masuk_antrean(): void
    {
        $user = User::factory()->teken()->create();
        $kertas = $this->kertas();

        $this->actingAs($user)->post(route('pelanggan.pesanan.store'), [
            'jenis_kertas_id' => $kertas->id,
            'items' => [
                [
                    'panjang_potong_cm' => 50,
                    'lebar_potong_cm' => 30,
                    'jumlah_potongan_diminta' => 4,
                ],
            ],
            'metode_pembayaran' => 'teken',
        ]);

        $pesanan = Pesanan::first();

        $this->assertSame('antre_potong', $pesanan->status_pesanan);
        $this->assertDatabaseHas('pembayaran', [
            'pesanan_id' => $pesanan->id,
            'status_pembayaran' => 'teken_belum_lunas',
        ]);
    }

    public function test_pesanan_tidak_bisa_diubah_saat_sedang_dipotong(): void
    {
        $user = User::factory()->create();
        $kertas = $this->kertas();

        $pesanan = Pesanan::create([
            'kode_pesanan' => 'ORD-20261203-0001',
            'user_id' => $user->id,
            'sumber_pesanan' => 'web',
            'nomor_urut' => 1,
            'status_pesanan' => 'sedang_dipotong',
            'total_harga' => 6500,
        ]);

        $pesanan->detail()->create([
            'jenis_kertas_id' => $kertas->id,
            'panjang_potong_cm' => 50,
            'lebar_potong_cm' => 30,
            'jumlah_potongan_diminta' => 4,
            'orientasi_potong' => 'normal',
            'hasil_per_plano' => 4,
            'jumlah_plano_dipakai' => 1,
            'harga_satuan_plano' => 6500,
            'subtotal' => 6500,
        ]);

        $response = $this->actingAs($user)->get(route('pelanggan.pesanan.edit', $pesanan));

        $response->assertRedirect(route('pelanggan.pesanan.show', $pesanan));
    }
}
