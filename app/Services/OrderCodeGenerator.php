<?php

namespace App\Services;

use App\Models\Pesanan;
use Illuminate\Support\Facades\DB;

class OrderCodeGenerator
{
    public function generate(): string
    {
        return DB::transaction(function () {
            $last = Pesanan::query()
                ->select('kode_pesanan')
                ->lockForUpdate()
                ->orderByDesc('id')
                ->first();

            $number = 1;
            if ($last && preg_match('/^CF-(\d+)$/', $last->kode_pesanan, $matches)) {
                $number = (int) $matches[1] + 1;
            }

            $code = sprintf('CF-%04d', $number);
            while (Pesanan::query()->where('kode_pesanan', $code)->exists()) {
                $number++;
                $code = sprintf('CF-%04d', $number);
            }

            return $code;
        });
    }
}
