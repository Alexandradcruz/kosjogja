<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TipeKamar extends Model
{
    protected $table = 'tipe_kamar';

    protected $fillable = [
        'nama_tipe',
        'jumlah_kamar',
        'harga_per_bulan',
        'fasilitas',
    ];

    protected function casts(): array
    {
        return [
            'fasilitas' => 'array',
        ];
    }

    public function kos(): BelongsTo
    {
        return $this->belongsTo(Kos::class);
    }
}
