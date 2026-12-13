<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaturan extends Model
{
    protected $table = 'pengaturan';

    protected $fillable = [
        'kunci',
        'nilai',
    ];

    public static function ambil(string $kunci, ?string $default = null): ?string
    {
        return static::query()->where('kunci', $kunci)->value('nilai') ?? $default;
    }

    public static function simpan(string $kunci, ?string $nilai): void
    {
        static::query()->updateOrCreate(['kunci' => $kunci], ['nilai' => $nilai]);
    }

    public static function formatWaDigits(?string $nomor): string
    {
        $digits = preg_replace('/\D+/', '', (string) $nomor);
        if (str_starts_with($digits, '0')) {
            return '62' . substr($digits, 1);
        }

        return $digits;
    }

    public static function waUrl(string $pesan = ''): string
    {
        $nomor = static::ambil('whatsapp', config('crazyfans.whatsapp'));
        $digits = static::formatWaDigits($nomor);
        $base = 'https://wa.me/' . $digits;

        return $pesan !== '' ? $base . '?text=' . rawurlencode($pesan) : $base;
    }

    public static function waCustomerUrl(string $nomor, string $pesan = ''): string
    {
        $digits = static::formatWaDigits($nomor);
        $base = 'https://wa.me/' . $digits;

        return $pesan !== '' ? $base . '?text=' . rawurlencode($pesan) : $base;
    }
}
