<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailPesanan extends Model
{
    protected $table = 'detail_pesanan';

    protected $fillable = [
        'pesanan_id',
        'jenis_kertas_id',
        'panjang_potong_cm',
        'lebar_potong_cm',
        'jumlah_potongan_diminta',
        'orientasi_potong',
        'hasil_per_plano',
        'jumlah_plano_dipakai',
        'harga_satuan_plano',
        'subtotal',
    ];

    protected function casts(): array
    {
        return [
            'panjang_potong_cm' => 'float',
            'lebar_potong_cm' => 'float',
            'jumlah_potongan_diminta' => 'integer',
            'hasil_per_plano' => 'integer',
            'jumlah_plano_dipakai' => 'integer',
            'harga_satuan_plano' => 'integer',
            'subtotal' => 'integer',
        ];
    }

    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(Pesanan::class);
    }

    public function jenisKertas(): BelongsTo
    {
        return $this->belongsTo(JenisKertas::class);
    }

    /**
     * Hitung hasil potong terbaik dari satu lembar plano.
     *
     * @return array{orientasi_potong:string,hasil_per_plano:int,jumlah_plano_dipakai:int,harga_satuan_plano:int,subtotal:int}|null
     */
    public static function hitungPotongan(
        float $panjangPlano,
        float $lebarPlano,
        float $panjangPotong,
        float $lebarPotong,
        int $jumlahDiminta,
        int $hargaPerPlano = 0,
        int $biayaPotongPerPlano = 0
    ): ?array {
        if ($panjangPotong <= 0 || $lebarPotong <= 0 || $jumlahDiminta <= 0) {
            return null;
        }

        $muatNormal = $panjangPotong <= $panjangPlano && $lebarPotong <= $lebarPlano;
        $muatDiputar = $panjangPotong <= $lebarPlano && $lebarPotong <= $panjangPlano;

        if (! $muatNormal && ! $muatDiputar) {
            return null;
        }

        $kapasitasNormal = (int) (floor($panjangPlano / $panjangPotong) * floor($lebarPlano / $lebarPotong));
        $kapasitasDiputar = (int) (floor($panjangPlano / $lebarPotong) * floor($lebarPlano / $panjangPotong));

        if ($kapasitasDiputar > $kapasitasNormal) {
            $hasilPerPlano = $kapasitasDiputar;
            $orientasi = 'diputar';
        } else {
            $hasilPerPlano = $kapasitasNormal;
            $orientasi = 'normal';
        }

        if ($hasilPerPlano < 1) {
            return null;
        }

        $jumlahPlano = (int) ceil($jumlahDiminta / $hasilPerPlano);
        $hargaSatuan = $hargaPerPlano + $biayaPotongPerPlano;

        return [
            'orientasi_potong' => $orientasi,
            'hasil_per_plano' => $hasilPerPlano,
            'jumlah_plano_dipakai' => $jumlahPlano,
            'harga_satuan_plano' => $hargaSatuan,
            'subtotal' => $jumlahPlano * $hargaSatuan,
        ];
    }

    /**
     * Hitung potongan langsung dari master jenis kertas.
     */
    public static function hitungDariKertas(
        JenisKertas $kertas,
        float $panjangPotong,
        float $lebarPotong,
        int $jumlahDiminta
    ): ?array {
        return static::hitungPotongan(
            (float) $kertas->panjang_plano_cm,
            (float) $kertas->lebar_plano_cm,
            $panjangPotong,
            $lebarPotong,
            $jumlahDiminta,
            (int) $kertas->harga_per_plano,
            (int) $kertas->biaya_potong_per_plano
        );
    }

    public function labelOrientasi(): string
    {
        return $this->orientasi_potong === 'diputar' ? 'Diputar' : 'Normal';
    }
}
