<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TahapanProduksi extends Model
{
    protected $table = 'tahapan_produksi';

    protected $fillable = [
        'nama_tahapan',
        'urutan',
    ];

    protected function casts(): array
    {
        return [
            'urutan' => 'integer',
        ];
    }

    public function pesanan(): HasMany
    {
        return $this->hasMany(Pesanan::class, 'id_tahapan_saat_ini');
    }

    public function riwayat(): HasMany
    {
        return $this->hasMany(RiwayatTahapan::class, 'id_tahapan');
    }
}
