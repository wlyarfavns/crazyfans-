<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pesanan extends Model
{
    protected $table = 'pesanan';

    protected $fillable = [
        'kode_pesanan',
        'id_pelanggan',
        'id_produk',
        'jumlah',
        'ukuran',
        'catatan',
        'sumber_pesanan',
        'total_tagihan',
        'status_pembayaran',
        'id_tahapan_saat_ini',
        'dibatalkan_pada',
    ];

    protected function casts(): array
    {
        return [
            'ukuran' => 'array',
            'jumlah' => 'integer',
            'total_tagihan' => 'integer',
            'dibatalkan_pada' => 'datetime',
        ];
    }

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan');
    }

    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class, 'id_produk');
    }

    public function tahapanSaatIni(): BelongsTo
    {
        return $this->belongsTo(TahapanProduksi::class, 'id_tahapan_saat_ini');
    }

    public function pembayaran(): HasMany
    {
        return $this->hasMany(Pembayaran::class, 'id_pesanan')->orderBy('tanggal')->orderBy('id');
    }

    public function desain(): HasMany
    {
        return $this->hasMany(Desain::class, 'id_pesanan');
    }

    public function riwayatTahapan(): HasMany
    {
        return $this->hasMany(RiwayatTahapan::class, 'id_pesanan')->orderByDesc('waktu')->orderByDesc('id');
    }

    public function getTotalMasukAttribute(): int
    {
        return (int) $this->pembayaran->sum('jumlah');
    }

    public function getSisaTagihanAttribute(): int
    {
        return max(0, (int) $this->total_tagihan - $this->total_masuk);
    }

    public function getLabelStatusPembayaranAttribute(): string
    {
        return match ($this->status_pembayaran) {
            'dp' => 'DP',
            'lunas' => 'Lunas',
            default => 'Belum Bayar',
        };
    }

    public function getNamaDisamarkanAttribute(): string
    {
        $nama = trim($this->pelanggan?->nama ?? '');
        if ($nama === '') {
            return '-';
        }
        $parts = preg_split('/\s+/', $nama);
        if (count($parts) === 1) {
            return mb_substr($parts[0], 0, 1) . str_repeat('*', max(2, mb_strlen($parts[0]) - 1));
        }
        return $parts[0] . ' ' . mb_substr($parts[count($parts) - 1], 0, 1) . '.';
    }

    public function scopeAktif($query)
    {
        return $query->whereNull('dibatalkan_pada');
    }
}
