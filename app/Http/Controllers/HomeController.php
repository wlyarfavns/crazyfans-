<?php

namespace App\Http\Controllers;

use App\Models\DokumenPengetahuan;
use App\Models\Produk;
use App\Models\TahapanProduksi;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $produk = Produk::query()->where('aktif', true)->orderBy('id')->take(8)->get();
        $tahapan = TahapanProduksi::query()->orderBy('urutan')->get();
        $kategoriRingkas = Produk::query()
            ->where('aktif', true)
            ->selectRaw('kategori, count(*) as jumlah')
            ->groupBy('kategori')
            ->orderBy('kategori')
            ->get();
        $faq = DokumenPengetahuan::query()
            ->whereIn('kategori', ['FAQ pemesanan', 'Tanya jawab pilihan'])
            ->orderBy('id')
            ->take(6)
            ->get();

        return view('public.home', compact('produk', 'tahapan', 'kategoriRingkas', 'faq'));
    }

    public function katalog(): View
    {
        $kategori = request()->string('kategori')->trim()->toString();
        $q = request()->string('q')->trim()->toString();
        $sort = request()->string('sort')->trim()->toString();

        $query = Produk::query()->where('aktif', true);

        if ($kategori !== '' && $kategori !== 'Semua') {
            $query->where('kategori', $kategori);
        }

        if ($q !== '') {
            $query->where(function ($builder) use ($q) {
                $builder->where('nama_produk', 'like', '%' . $q . '%')
                    ->orWhere('bahan', 'like', '%' . $q . '%')
                    ->orWhere('kategori', 'like', '%' . $q . '%')
                    ->orWhere('deskripsi_singkat', 'like', '%' . $q . '%');
            });
        }

        match ($sort) {
            'termurah' => $query->orderBy('harga_dasar'),
            'termahal' => $query->orderByDesc('harga_dasar'),
            'nama' => $query->orderBy('nama_produk'),
            default => $query->orderBy('id'),
        };

        $produk = $query->paginate(8)->withQueryString();

        $allAktif = Produk::query()->where('aktif', true)->get(['kategori']);
        $kategoriCount = $allAktif->groupBy('kategori')->map->count();
        $daftarKategori = collect(['Semua' => $allAktif->count()])
            ->merge($kategoriCount);

        return view('public.katalog', compact('produk', 'daftarKategori', 'kategori', 'q', 'sort'));
    }

    public function detailProduk(string $slug): View
    {
        $produk = Produk::query()->where('slug', $slug)->where('aktif', true)->firstOrFail();

        return view('public.produk-detail', compact('produk'));
    }

    public function caraOrder(): View
    {
        return view('public.cara-order');
    }

    public function faq(): View
    {
        $q = request()->string('q')->trim()->toString();
        $kategori = request()->string('kategori')->trim()->toString();
        $query = DokumenPengetahuan::query()->orderBy('kategori')->orderBy('id');

        if ($kategori !== '' && $kategori !== 'Semua') {
            $query->where('kategori', $kategori);
        }

        if ($q !== '') {
            $query->where(function ($builder) use ($q) {
                $builder->where('judul', 'like', '%' . $q . '%')
                    ->orWhere('isi', 'like', '%' . $q . '%')
                    ->orWhere('kategori', 'like', '%' . $q . '%');
            });
        }

        $daftarKategori = DokumenPengetahuan::query()
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori')
            ->prepend('Semua');

        $dokumen = $query->get()->groupBy('kategori');

        return view('public.faq', compact('dokumen', 'q', 'kategori', 'daftarKategori'));
    }

    public function hubungi(): View
    {
        return view('public.hubungi');
    }
}
