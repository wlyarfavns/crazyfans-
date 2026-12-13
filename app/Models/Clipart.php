<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Clipart extends Model
{
    protected $table = 'clipart';

    protected $fillable = [
        'nama',
        'berkas',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'aktif' => 'boolean',
        ];
    }
}
