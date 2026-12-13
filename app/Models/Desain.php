<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Desain extends Model
{
    protected $table = 'desain';

    protected $fillable = [
        'id_pesanan',
        'session_key',
        'tampak',
        'warna_kaos',
        'data_json',
        'berkas_pratinjau',
        'sumber',
    ];

    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(Pesanan::class, 'id_pesanan');
    }
}
