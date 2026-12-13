<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Produk extends Model
{
    protected $table = 'produk';

    protected $fillable = [
        'nama_produk',
        'slug',
        'kategori',
        'bahan',
        'gsm',
        'deskripsi_singkat',
        'harga_dasar',
        'gambar',
        'warna_tersedia',
        'ukuran_tersedia',
        'badge',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'warna_tersedia' => 'array',
            'ukuran_tersedia' => 'array',
            'aktif' => 'boolean',
            'harga_dasar' => 'integer',
            'gsm' => 'integer',
        ];
    }

    public function pesanan(): HasMany
    {
        return $this->hasMany(Pesanan::class, 'id_produk');
    }

    public function mockupType(): string
    {
        $key = strtolower($this->slug . ' ' . $this->kategori . ' ' . $this->nama_produk);

        if (str_contains($key, 'hoodie')) {
            return 'hoodie';
        }
        if (str_contains($key, 'coach') || str_contains($key, 'windbreaker') || str_contains($key, 'jaket')) {
            return 'coach';
        }
        if (str_contains($key, 'pdh') || str_contains($key, 'kemeja')) {
            return 'pdh';
        }
        if (str_contains($key, 'polo')) {
            return 'polo';
        }
        if (str_contains($key, 'bendera') || str_contains($key, 'spanduk')) {
            return 'bendera';
        }
        if (str_contains($key, 'totebag') || str_contains($key, 'tas')) {
            return 'totebag';
        }
        if (str_contains($key, 'panjang') || str_contains($key, 'long')) {
            return 'longsleeve';
        }
        if (str_contains($key, 'oversize') || str_contains($key, 'boxy')) {
            return 'oversize';
        }

        return 'kaos';
    }

    public function mockupPhoto(): string
    {
        if ($this->gambar) {
            return Storage::disk('public')->url($this->gambar);
        }

        return match ($this->mockupType()) {
            'hoodie' => asset('assets/mockups/jaket-hoodie.jpg'),
            'coach' => asset('assets/mockups/jaket-coach.jpg'),
            'pdh' => asset('assets/mockups/kemeja-pdh.jpg'),
            'polo' => asset('assets/mockups/polo-bordir.jpg'),
            'bendera' => asset('assets/mockups/bendera-kain.jpg'),
            'totebag' => asset('assets/mockups/totebag-kanvas.jpg'),
            'longsleeve' => asset('assets/mockups/kaos-lengan-panjang.jpg'),
            'oversize' => asset('assets/mockups/kaos-oversize.jpg'),
            default => asset('assets/mockups/kaos-depan.jpg'),
        };
    }

    public function mockupConfig(): array
    {
        $frontBackDefault = [
            'front' => asset('assets/mockups/kaos-base-shading.png'),
            'back' => asset('assets/mockups/kaos-back-shading.png'),
            'area' => ['left' => 28.5, 'top' => 24, 'width' => 43, 'height' => 54],
        ];

        return match ($this->mockupType()) {
            'hoodie' => [
                'front' => asset('assets/mockups/jaket-hoodie-shading.png'),
                'back' => asset('assets/mockups/jaket-hoodie-shading.png'),
                'area' => ['left' => 31, 'top' => 32, 'width' => 38, 'height' => 32],
            ],
            'coach' => [
                'front' => asset('assets/mockups/jaket-coach-shading.png'),
                'back' => asset('assets/mockups/jaket-coach-shading.png'),
                'area' => ['left' => 31, 'top' => 28, 'width' => 38, 'height' => 44],
            ],
            'pdh' => [
                'front' => asset('assets/mockups/kemeja-pdh-shading.png'),
                'back' => asset('assets/mockups/kemeja-pdh-shading.png'),
                'area' => ['left' => 30, 'top' => 30, 'width' => 40, 'height' => 38],
            ],
            'polo' => [
                'front' => asset('assets/mockups/polo-bordir-shading.png'),
                'back' => asset('assets/mockups/polo-bordir-shading.png'),
                'area' => ['left' => 31, 'top' => 28, 'width' => 38, 'height' => 42],
            ],
            'bendera' => [
                'front' => asset('assets/mockups/bendera-kain-shading.png'),
                'back' => asset('assets/mockups/bendera-kain-shading.png'),
                'area' => ['left' => 16, 'top' => 27, 'width' => 68, 'height' => 46],
            ],
            'totebag' => [
                'front' => asset('assets/mockups/totebag-kanvas-shading.png'),
                'back' => asset('assets/mockups/totebag-kanvas-shading.png'),
                'area' => ['left' => 31, 'top' => 46, 'width' => 38, 'height' => 36],
            ],
            'longsleeve' => [
                'front' => asset('assets/mockups/kaos-lengan-panjang-shading.png'),
                'back' => asset('assets/mockups/kaos-lengan-panjang-shading.png'),
                'area' => ['left' => 32, 'top' => 25, 'width' => 36, 'height' => 50],
            ],
            default => $frontBackDefault,
        };
    }

    public static function photoForKategori(string $kategori): string
    {
        $k = strtolower($kategori);
        if (str_contains($k, 'jaket') || str_contains($k, 'hoodie')) {
            return asset('assets/mockups/jaket-hoodie.jpg');
        }
        if (str_contains($k, 'kemeja') || str_contains($k, 'pdh')) {
            return asset('assets/mockups/kemeja-pdh.jpg');
        }
        if (str_contains($k, 'polo')) {
            return asset('assets/mockups/polo-bordir.jpg');
        }
        if (str_contains($k, 'bendera')) {
            return asset('assets/mockups/bendera-kain.jpg');
        }
        if (str_contains($k, 'aksesori') || str_contains($k, 'totebag')) {
            return asset('assets/mockups/totebag-kanvas.jpg');
        }
        if (str_contains($k, 'panjang')) {
            return asset('assets/mockups/kaos-lengan-panjang.jpg');
        }
        if (str_contains($k, 'oversize')) {
            return asset('assets/mockups/kaos-oversize.jpg');
        }

        return asset('assets/mockups/kaos-depan.jpg');
    }
}
