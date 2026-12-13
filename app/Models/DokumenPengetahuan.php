<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DokumenPengetahuan extends Model
{
    protected $table = 'dokumen_pengetahuan';

    protected $fillable = [
        'judul',
        'kategori',
        'isi',
        'diperbarui',
    ];

    protected function casts(): array
    {
        return [
            'diperbarui' => 'datetime',
        ];
    }
}
