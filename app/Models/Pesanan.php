<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pesanan extends Model
{
    protected $table = 'pesanan';

    protected $fillable = [
        'kode_pesanan',
        'user_id',
        'sumber_pesanan',
        'nomor_urut',
        'status_pesanan',
        'total_harga',
        'catatan_pelanggan',
        'catatan_pengelola',
    ];

    protected function casts(): array
    {
        return [
            'nomor_urut' => 'integer',
            'total_harga' => 'integer',
        ];
    }

    public const STATUS = [
        'menunggu_konfirmasi' => 'Menunggu Konfirmasi',
        'antre_potong' => 'Antre Potong',
        'sedang_dipotong' => 'Sedang Dipotong',
        'siap_diambil' => 'Siap Diambil',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];

    public const STATUS_AKTIF = [
        'menunggu_konfirmasi',
        'antre_potong',
        'sedang_dipotong',
        'siap_diambil',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function detail(): HasMany
    {
        return $this->hasMany(DetailPesanan::class);
    }

    public function pembayaran(): HasOne
    {
        return $this->hasOne(Pembayaran::class);
    }

    public function logPerubahan(): HasMany
    {
        return $this->hasMany(LogPerubahanPesanan::class)->latest();
    }

    public static function generateKodePesanan(): string
    {
        $prefix = 'ORD-' . now()->format('Ymd') . '-';
        $nomor = static::where('kode_pesanan', 'like', $prefix . '%')->count() + 1;

        do {
            $kode = $prefix . str_pad((string) $nomor, 4, '0', STR_PAD_LEFT);
            $nomor++;
        } while (static::where('kode_pesanan', $kode)->exists());

        return $kode;
    }

    public static function nextNomorUrut(): int
    {
        return ((int) static::whereIn('status_pesanan', self::STATUS_AKTIF)->max('nomor_urut')) + 1;
    }

    public function labelStatus(): string
    {
        return self::STATUS[$this->status_pesanan] ?? ucfirst(str_replace('_', ' ', $this->status_pesanan));
    }

    public function warnaStatus(): string
    {
        return match ($this->status_pesanan) {
            'menunggu_konfirmasi' => 'warning',
            'antre_potong' => 'info',
            'sedang_dipotong' => 'primary',
            'siap_diambil' => 'success',
            'selesai' => 'secondary',
            'dibatalkan' => 'danger',
            default => 'secondary',
        };
    }

    public function bisaDiubahPelanggan(): bool
    {
        return in_array($this->status_pesanan, ['menunggu_konfirmasi', 'antre_potong'], true);
    }

    public function sudahFinal(): bool
    {
        return in_array($this->status_pesanan, ['selesai', 'dibatalkan'], true);
    }

    public function totalLembar(): int
    {
        return (int) $this->detail->sum('jumlah_potongan_diminta');
    }

    public function totalPlano(): int
    {
        return (int) $this->detail->sum('jumlah_plano_dipakai');
    }
}
