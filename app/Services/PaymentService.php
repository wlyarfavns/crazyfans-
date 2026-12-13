<?php

namespace App\Services;

use App\Models\Pembayaran;
use App\Models\Pesanan;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class PaymentService
{
    public function record(Pesanan $pesanan, string $jenis, int $jumlah, string $tanggal, ?string $catatan = null): Pembayaran
    {
        if ($pesanan->dibatalkan_pada !== null) {
            throw new InvalidArgumentException('Pesanan yang dibatalkan tidak dapat menerima pembayaran.');
        }

        if ($jumlah <= 0) {
            throw new InvalidArgumentException('Jumlah pembayaran harus lebih dari 0.');
        }

        return DB::transaction(function () use ($pesanan, $jenis, $jumlah, $tanggal, $catatan) {
            $locked = Pesanan::query()->with('pembayaran')->lockForUpdate()->findOrFail($pesanan->id);
            $sisa = $locked->sisa_tagihan;

            if ($sisa <= 0) {
                throw new InvalidArgumentException('Pesanan ini sudah lunas.');
            }

            if ($jumlah > $sisa) {
                throw new InvalidArgumentException('Jumlah pembayaran melebihi sisa tagihan Rp ' . number_format($sisa, 0, ',', '.') . '.');
            }

            $pembayaran = Pembayaran::query()->create([
                'id_pesanan' => $locked->id,
                'jenis' => $jenis,
                'jumlah' => $jumlah,
                'tanggal' => $tanggal,
                'catatan' => $catatan,
            ]);

            $this->syncStatus($locked);

            return $pembayaran;
        });
    }

    public function syncStatus(Pesanan $pesanan): string
    {
        $totalMasuk = (int) $pesanan->pembayaran()->sum('jumlah');
        $status = 'belum_bayar';

        if ($totalMasuk >= (int) $pesanan->total_tagihan && (int) $pesanan->total_tagihan > 0) {
            $status = 'lunas';
        } elseif ($totalMasuk > 0) {
            $status = 'dp';
        }

        $pesanan->update(['status_pembayaran' => $status]);

        return $status;
    }
}
