<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';

    protected $fillable = [
        'pesanan_id',
        'metode_pembayaran',
        'status_pembayaran',
        'bukti_transfer',
        'tanggal_bayar',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_bayar' => 'datetime',
        ];
    }

    public const METODE = [
        'transfer' => 'Transfer',
        'tunai' => 'Tunai',
        'teken' => 'Teken',
    ];

    public const STATUS = [
        'belum_bayar' => 'Belum Bayar',
        'menunggu_verifikasi' => 'Menunggu Verifikasi',
        'lunas' => 'Lunas',
        'teken_belum_lunas' => 'Teken Belum Lunas',
    ];

    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(Pesanan::class);
    }

    public function labelMetode(): string
    {
        return self::METODE[$this->metode_pembayaran] ?? ucfirst($this->metode_pembayaran);
    }

    public function labelStatus(): string
    {
        return self::STATUS[$this->status_pembayaran] ?? ucfirst(str_replace('_', ' ', $this->status_pembayaran));
    }

    public function warnaStatus(): string
    {
        return match ($this->status_pembayaran) {
            'lunas' => 'success',
            'menunggu_verifikasi' => 'info',
            'teken_belum_lunas' => 'warning',
            default => 'danger',
        };
    }

    public function getBuktiUrlAttribute(): ?string
    {
        return $this->bukti_transfer ? asset('storage/' . $this->bukti_transfer) : null;
    }
}
