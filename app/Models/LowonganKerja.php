<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LowonganKerja extends Model
{
    protected $table = 'lowongan_kerja';

    protected $fillable = [
        'judul',
        'slug',
        'departemen',
        'lokasi',
        'opsi_penempatan',
        'deskripsi',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'opsi_penempatan' => 'array',
            'aktif' => 'boolean',
        ];
    }

    public function lamaran(): HasMany
    {
        return $this->hasMany(LamaranKerja::class, 'id_lowongan');
    }
}
