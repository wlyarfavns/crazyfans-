<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogChat extends Model
{
    protected $table = 'log_chat';

    protected $fillable = [
        'pertanyaan',
        'jawaban',
        'skor',
        'dokumen_terpakai',
        'dialihkan_ke_admin',
        'waktu',
    ];

    protected function casts(): array
    {
        return [
            'skor' => 'float',
            'dokumen_terpakai' => 'array',
            'dialihkan_ke_admin' => 'boolean',
            'waktu' => 'datetime',
        ];
    }
}
