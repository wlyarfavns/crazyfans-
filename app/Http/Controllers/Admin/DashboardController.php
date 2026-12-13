<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\TahapanProduksi;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $tahapan = TahapanProduksi::query()->orderBy('urutan')->get();
        $aktifQuery = Pesanan::query()->aktif();

        $jumlahPerTahap = $tahapan->map(function ($t) use ($aktifQuery) {
            return [
                'id' => $t->id,
                'nama' => $t->nama_tahapan,
                'urutan' => $t->urutan,
                'jumlah' => (clone $aktifQuery)->where('id_tahapan_saat_ini', $t->id)->count(),
            ];
        });

        $totalAktif = (clone $aktifQuery)->count();
        $totalPelanggan = Pelanggan::query()->count();
        $totalProduk = Produk::query()->where('aktif', true)->count();

        $pembayaranCounts = [
            'belum_bayar' => (clone $aktifQuery)->where('status_pembayaran', 'belum_bayar')->count(),
            'dp' => (clone $aktifQuery)->where('status_pembayaran', 'dp')->count(),
            'lunas' => (clone $aktifQuery)->where('status_pembayaran', 'lunas')->count(),
        ];

        $pesananTerbaru = Pesanan::query()
            ->with(['pelanggan', 'produk', 'tahapanSaatIni'])
            ->latest('id')
            ->take(6)
            ->get();

        return view('admin.dashboard', compact(
            'jumlahPerTahap',
            'totalAktif',
            'totalPelanggan',
            'totalProduk',
            'pembayaranCounts',
            'pesananTerbaru'
        ));
    }
}
