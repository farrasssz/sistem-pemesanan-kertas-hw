<?php

namespace Tests\Feature;

use App\Models\JenisKertas;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HalamanTest extends TestCase
{
    use RefreshDatabase;

    private function kertas(): JenisKertas
    {
        return JenisKertas::create([
            'nama_kertas' => 'Samson',
            'gramatur' => '80 gsm',
            'deskripsi' => 'Kertas kraft cokelat.',
            'panjang_plano_cm' => 100,
            'lebar_plano_cm' => 65,
            'harga_per_plano' => 3000,
            'biaya_potong_per_plano' => 0,
            'stok_plano' => 100,
            'is_aktif' => true,
        ]);
    }

    private function pesanan(User $user, JenisKertas $kertas, string $status = 'menunggu_konfirmasi'): Pesanan
    {
        $pesanan = Pesanan::create([
            'kode_pesanan' => 'ORD-20261203-0001',
            'user_id' => $user->id,
            'sumber_pesanan' => 'web',
            'nomor_urut' => 1,
            'status_pesanan' => $status,
            'total_harga' => 19500,
        ]);

        $pesanan->detail()->create([
            'jenis_kertas_id' => $kertas->id,
            'panjang_potong_cm' => 50,
            'lebar_potong_cm' => 30,
            'jumlah_potongan_diminta' => 10,
            'orientasi_potong' => 'normal',
            'hasil_per_plano' => 4,
            'jumlah_plano_dipakai' => 3,
            'harga_satuan_plano' => 6500,
            'subtotal' => 19500,
        ]);

        Pembayaran::create([
            'pesanan_id' => $pesanan->id,
            'metode_pembayaran' => 'transfer',
            'status_pembayaran' => 'belum_bayar',
        ]);

        return $pesanan;
    }

    public function test_halaman_publik_dan_auth_dapat_dirender(): void
    {
        $kertas = $this->kertas();

        $this->get(route('katalog'))->assertOk();
        $this->get(route('katalog.show', $kertas))->assertOk();
        $this->get(route('login'))->assertOk();
        $this->get(route('register'))->assertOk();
    }

    public function test_seluruh_halaman_pengelola_dapat_dirender(): void
    {
        $admin = User::factory()->pengelola()->create();
        $pelanggan = User::factory()->create();
        $kertas = $this->kertas();
        $pesanan = $this->pesanan($pelanggan, $kertas, 'siap_diambil');

        $this->actingAs($admin)->get(route('dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('pengelola.pesanan.index'))->assertOk();
        $this->actingAs($admin)->get(route('pengelola.pesanan.show', $pesanan))->assertOk();
        $this->actingAs($admin)->get(route('pengelola.pesanan.cetak', $pesanan))->assertOk();
        $this->actingAs($admin)->get(route('pengelola.pesanan.create-whatsapp'))->assertOk();
        $this->actingAs($admin)->get(route('pengelola.jenis-kertas.index'))->assertOk();
        $this->actingAs($admin)->get(route('pengelola.jenis-kertas.create'))->assertOk();
        $this->actingAs($admin)->get(route('pengelola.jenis-kertas.edit', $kertas))->assertOk();
        $this->actingAs($admin)->get(route('pengelola.pelanggan.index'))->assertOk();
    }

    public function test_seluruh_halaman_pelanggan_dapat_dirender(): void
    {
        $pelanggan = User::factory()->create();
        $kertas = $this->kertas();
        $pesanan = $this->pesanan($pelanggan, $kertas);

        $this->actingAs($pelanggan)->get(route('dashboard'))->assertRedirect(route('katalog'));
        $this->actingAs($pelanggan)->get(route('katalog'))->assertOk();
        $this->actingAs($pelanggan)->get(route('pelanggan.pesanan.index'))->assertOk();
        $this->actingAs($pelanggan)->get(route('pelanggan.pesanan.create', $kertas))->assertOk();
        $this->actingAs($pelanggan)->get(route('pelanggan.pesanan.show', $pesanan))->assertOk();
        $this->actingAs($pelanggan)->get(route('pelanggan.pesanan.edit', $pesanan))->assertOk();
    }
}
