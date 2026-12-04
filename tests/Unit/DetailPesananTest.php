<?php

namespace Tests\Unit;

use App\Models\DetailPesanan;
use PHPUnit\Framework\TestCase;

class DetailPesananTest extends TestCase
{
    public function test_kasus_1_plano_100x65_potong_50x30_hasil_normal(): void
    {
        $hasil = DetailPesanan::hitungPotongan(100, 65, 50, 30, 10, 6500, 0);

        $this->assertNotNull($hasil);
        $this->assertSame('normal', $hasil['orientasi_potong']);
        $this->assertSame(4, $hasil['hasil_per_plano']);
        $this->assertSame(3, $hasil['jumlah_plano_dipakai']);
        $this->assertSame(6500, $hasil['harga_satuan_plano']);
        $this->assertSame(19500, $hasil['subtotal']);
    }

    public function test_kasus_2_plano_100x65_potong_32x50_hasil_diputar(): void
    {
        $hasil = DetailPesanan::hitungPotongan(100, 65, 32, 50, 6, 3000, 0);

        $this->assertNotNull($hasil);
        $this->assertSame('diputar', $hasil['orientasi_potong']);
        $this->assertSame(4, $hasil['hasil_per_plano']);
        $this->assertSame(2, $hasil['jumlah_plano_dipakai']);
        $this->assertSame(6000, $hasil['subtotal']);
    }

    public function test_ukuran_yang_tidak_muat_menghasilkan_null(): void
    {
        $this->assertNull(DetailPesanan::hitungPotongan(100, 65, 120, 20, 5));
    }

    public function test_biaya_potong_masuk_ke_harga_satuan(): void
    {
        $hasil = DetailPesanan::hitungPotongan(100, 65, 50, 30, 4, 6500, 500);

        $this->assertNotNull($hasil);
        $this->assertSame(7000, $hasil['harga_satuan_plano']);
        $this->assertSame(7000, $hasil['subtotal']);
    }
}
