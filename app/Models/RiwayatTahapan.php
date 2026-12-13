<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatTahapan extends Model
{
    public $timestamps = false;

    protected $table = 'riwayat_tahapan';

    protected $fillable = [
        'id_pesanan',
        'id_tahapan',
        'catatan',
        'waktu',
    ];

    protected function casts(): array
    {
        return [
            'waktu' => 'datetime',
        ];
    }

    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(Pesanan::class, 'id_pesanan');
    }

    public function tahapan(): BelongsTo
    {
        return $this->belongsTo(TahapanProduksi::class, 'id_tahapan');
    }
}
