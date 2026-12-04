<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kos extends Model
{
    protected $table = 'kos';

    protected $fillable = [
        'nama',
        'slug',
        'area',
        'alamat',
        'jenis',
        'kontak_pemilik',
        'foto',
        'fasilitas_umum',
        'deskripsi',
        'diterbitkan',
    ];

    protected function casts(): array
    {
        return [
            'fasilitas_umum' => 'array',
            'diterbitkan' => 'boolean',
        ];
    }

    // Dipakai di Blade sebagai $kos->foto_url
    public function getFotoUrlAttribute(): ?string
    {
        if (! $this->foto) {
            return null;
        }

        return filter_var($this->foto, FILTER_VALIDATE_URL)
            ? $this->foto
            : asset('storage/'.$this->foto);
    }

    public function tipeKamar(): HasMany
    {
        return $this->hasMany(TipeKamar::class);
    }
}
