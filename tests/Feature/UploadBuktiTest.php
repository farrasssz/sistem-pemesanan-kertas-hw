<?php

namespace Tests\Feature;

use App\Models\JenisKertas;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UploadBuktiTest extends TestCase
{
    use RefreshDatabase;

    private function pesananTransfer(User $user): Pesanan
    {
        $kertas = JenisKertas::create([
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

        $pesanan = Pesanan::create([
            'kode_pesanan' => 'ORD-20261204-0001',
            'user_id' => $user->id,
            'sumber_pesanan' => 'web',
            'nomor_urut' => 1,
            'status_pesanan' => 'menunggu_konfirmasi',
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

    public function test_pelanggan_dapat_mengunggah_bukti_transfer_png(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();
        $pesanan = $this->pesananTransfer($user);

        $file = UploadedFile::fake()->image('bukti-transfer.png', 800, 600)->size(500);

        $response = $this->actingAs($user)->post(
            route('pelanggan.pesanan.upload-bukti', $pesanan),
            ['bukti_transfer' => $file]
        );

        $response->assertRedirect(route('pelanggan.pesanan.show', $pesanan));
        $response->assertSessionHasNoErrors();

        $pembayaran = $pesanan->fresh()->pembayaran;

        $this->assertSame('menunggu_verifikasi', $pembayaran->status_pembayaran);
        $this->assertNotNull($pembayaran->bukti_transfer);
        $this->assertTrue(str_ends_with($pembayaran->bukti_transfer, '.png'));
        Storage::disk('public')->assertExists($pembayaran->bukti_transfer);
    }

    public function test_form_pesanan_memakai_enctype_multipart(): void
    {
        $user = User::factory()->create();
        $this->pesananTransfer($user);

        $kertas = JenisKertas::first();

        $this->actingAs($user)
            ->get(route('pelanggan.pesanan.create', $kertas))
            ->assertOk()
            ->assertSee('enctype="multipart/form-data"', false);
    }

    public function test_bukti_transfer_png_dapat_diunggah_saat_membuat_pesanan(): void
    {
        Storage::fake('public');

        $user = User::factory()->create(['boleh_teken' => false]);
        $kertas = JenisKertas::first() ?? JenisKertas::create([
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

        $file = UploadedFile::fake()->image('pucuk.png', 341, 401)->size(49);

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
            'bukti_transfer' => $file,
        ]);

        $pesanan = Pesanan::first();

        $this->assertNotNull($pesanan);
        $response->assertRedirect(route('pelanggan.pesanan.show', $pesanan));
        $response->assertSessionHasNoErrors();
        $this->assertSame('menunggu_verifikasi', $pesanan->pembayaran->status_pembayaran);
        Storage::disk('public')->assertExists($pesanan->pembayaran->bukti_transfer);
    }

    public function test_upload_png_diatas_2mb_ditolak_dengan_pesan_validasi(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();
        $pesanan = $this->pesananTransfer($user);

        $file = UploadedFile::fake()->image('bukti-besar.png', 3000, 3000)->size(3000);

        $response = $this->actingAs($user)->post(
            route('pelanggan.pesanan.upload-bukti', $pesanan),
            ['bukti_transfer' => $file]
        );

        $response->assertSessionHasErrors('bukti_transfer');
        $this->assertSame('belum_bayar', $pesanan->fresh()->pembayaran->status_pembayaran);
    }
}
