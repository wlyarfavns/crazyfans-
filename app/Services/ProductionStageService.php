<?php

namespace App\Services;

use App\Models\Pesanan;
use App\Models\RiwayatTahapan;
use App\Models\TahapanProduksi;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class ProductionStageService
{
    public function moveTo(Pesanan $pesanan, TahapanProduksi $target, ?string $catatan = null): Pesanan
    {
        if ($pesanan->dibatalkan_pada !== null) {
            throw new InvalidArgumentException('Tahapan pesanan yang dibatalkan tidak dapat diubah.');
        }

        return DB::transaction(function () use ($pesanan, $target, $catatan) {
            $locked = Pesanan::query()->with('tahapanSaatIni')->lockForUpdate()->findOrFail($pesanan->id);
            $currentUrutan = $locked->tahapanSaatIni?->urutan ?? 0;

            if ($target->urutan === $currentUrutan) {
                throw new InvalidArgumentException('Pesanan sudah berada pada tahap ' . $target->nama_tahapan . '.');
            }

            if ($currentUrutan > 0 && abs($target->urutan - $currentUrutan) !== 1) {
                throw new InvalidArgumentException('Tahapan produksi hanya dapat maju satu langkah atau mundur satu langkah untuk koreksi.');
            }

            if (mb_strtolower($target->nama_tahapan) === 'sablon' && $locked->status_pembayaran === 'belum_bayar') {
                throw new InvalidArgumentException('DP diperlukan sebelum proses sablon dimulai.');
            }

            $locked->update(['id_tahapan_saat_ini' => $target->id]);

            RiwayatTahapan::query()->create([
                'id_pesanan' => $locked->id,
                'id_tahapan' => $target->id,
                'catatan' => $catatan,
                'waktu' => now(),
            ]);

            return $locked->refresh();
        });
    }

    public function canMoveTo(Pesanan $pesanan, TahapanProduksi $target): array
    {
        if ($pesanan->dibatalkan_pada !== null) {
            return [false, 'Pesanan telah dibatalkan.'];
        }

        $currentUrutan = $pesanan->tahapanSaatIni?->urutan ?? 0;

        if ($target->urutan === $currentUrutan) {
            return [false, 'Tahap aktif saat ini.'];
        }

        if ($currentUrutan > 0 && abs($target->urutan - $currentUrutan) !== 1) {
            return [false, 'Perpindahan tahap harus berurutan.'];
        }

        if (mb_strtolower($target->nama_tahapan) === 'sablon' && $pesanan->status_pembayaran === 'belum_bayar') {
            return [false, 'DP diperlukan sebelum proses sablon dimulai.'];
        }

        return [true, null];
    }
}
