<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LamaranKerja extends Model
{
    protected $table = 'lamaran_kerja';

    protected $fillable = [
        'id_lowongan',
        'nama_lengkap',
        'jenis_kelamin',
        'tempat_lahir',
        'tahun_lahir',
        'alamat_lengkap',
        'negara',
        'kab_kota',
        'kelurahan',
        'nomor_wa',
        'skills',
        'perusahaan_terakhir',
        'posisi_terakhir',
        'alasan_resign',
        'gaji_terakhir',
        'gaji_diharapkan',
        'lokasi_penempatan',
        'berkas_cv',
        'berkas_pendukung',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'skills' => 'array',
            'gaji_terakhir' => 'integer',
            'gaji_diharapkan' => 'integer',
        ];
    }

    public function lowongan(): BelongsTo
    {
        return $this->belongsTo(LowonganKerja::class, 'id_lowongan');
    }
}
