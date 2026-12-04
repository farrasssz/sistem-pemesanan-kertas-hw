<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LogPerubahanPesanan extends Model
{
    protected $table = 'log_perubahan_pesanan';

    protected $fillable = [
        'pesanan_id',
        'user_id',
        'aksi',
        'keterangan',
    ];

    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(Pesanan::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
