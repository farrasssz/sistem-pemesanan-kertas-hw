<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JenisKertas extends Model
{
    protected $table = 'jenis_kertas';

    protected $fillable = [
        'nama_kertas',
        'gramatur',
        'deskripsi',
        'gambar',
        'panjang_plano_cm',
        'lebar_plano_cm',
        'harga_per_plano',
        'biaya_potong_per_plano',
        'stok_plano',
        'is_aktif',
    ];

    protected function casts(): array
    {
        return [
            'panjang_plano_cm' => 'float',
            'lebar_plano_cm' => 'float',
            'harga_per_plano' => 'integer',
            'biaya_potong_per_plano' => 'integer',
            'stok_plano' => 'integer',
            'is_aktif' => 'boolean',
        ];
    }

    public function detailPesanan(): HasMany
    {
        return $this->hasMany(DetailPesanan::class);
    }

    public function getGambarUrlAttribute(): string
    {
        if (! $this->gambar) {
            return asset('images/kertas/placeholder.svg');
        }

        $path = str_replace(' ', '%20', $this->gambar);

        if (str_starts_with($this->gambar, 'images/')) {
            return asset($path);
        }

        return asset('storage/' . $path);
    }

    public function getHargaSatuanPlanoAttribute(): int
    {
        return (int) $this->harga_per_plano + (int) $this->biaya_potong_per_plano;
    }
}
