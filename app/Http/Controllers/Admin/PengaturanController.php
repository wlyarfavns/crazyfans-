<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Clipart;
use App\Models\Pengaturan;
use App\Models\Produk;
use App\Models\TahapanProduksi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PengaturanController extends Controller
{
    public function index(): View
    {
        $produk = Produk::query()->orderBy('id')->get();
        $tahapan = TahapanProduksi::query()->orderBy('urutan')->get();
        $cliparts = Clipart::query()->orderBy('id')->get();
        $info = [
            'alamat' => Pengaturan::ambil('alamat', config('crazyfans.alamat')),
            'whatsapp' => Pengaturan::ambil('whatsapp', config('crazyfans.whatsapp')),
            'jam_layanan' => Pengaturan::ambil('jam_layanan', '[ISI OLEH PEMILIK]'),
        ];

        return view('admin.pengaturan.index', compact('produk', 'tahapan', 'cliparts', 'info'));
    }

    public function updateToko(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'alamat' => ['required', 'string', 'max:400'],
            'whatsapp' => ['required', 'string', 'max:30'],
            'jam_layanan' => ['required', 'string', 'max:200'],
        ]);

        Pengaturan::simpan('alamat', $validated['alamat']);
        Pengaturan::simpan('whatsapp', $validated['whatsapp']);
        $waDigits = Pengaturan::formatWaDigits($validated['whatsapp']);
        Pengaturan::simpan('whatsapp_link', 'https://wa.me/' . $waDigits);
        Pengaturan::simpan('jam_layanan', $validated['jam_layanan']);

        return back()->with('sukses', 'Informasi toko berhasil diperbarui.');
    }

    public function storeProduk(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_produk' => ['required', 'string', 'max:150'],
            'kategori' => ['required', 'string', 'max:80'],
            'bahan' => ['required', 'string', 'max:150'],
            'gsm' => ['nullable', 'integer', 'min:50', 'max:600'],
            'harga_dasar' => ['required', 'integer', 'min:1000'],
            'deskripsi_singkat' => ['nullable', 'string', 'max:400'],
            'badge' => ['nullable', 'string', 'max:50'],
            'gambar' => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:5120'],
        ]);

        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('produk', 'public');
        }

        $slug = Str::slug($validated['nama_produk']);
        if (Produk::query()->where('slug', $slug)->exists()) {
            $slug .= '-' . Str::random(4);
        }

        Produk::query()->create([
            'nama_produk' => $validated['nama_produk'],
            'slug' => $slug,
            'kategori' => $validated['kategori'],
            'bahan' => $validated['bahan'],
            'gsm' => $validated['gsm'] ?? null,
            'harga_dasar' => (int) $validated['harga_dasar'],
            'deskripsi_singkat' => $validated['deskripsi_singkat'] ?? null,
            'badge' => $validated['badge'] ?? null,
            'gambar' => $gambarPath,
            'warna_tersedia' => [
                ['nama' => 'Hitam', 'hex' => '#14161C'],
                ['nama' => 'Putih', 'hex' => '#F7F7F5'],
                ['nama' => 'Navy', 'hex' => '#1E2A44'],
            ],
            'ukuran_tersedia' => ['S', 'M', 'L', 'XL', 'XXL', '3XL'],
            'aktif' => true,
        ]);

        return back()->with('sukses', 'Produk baru berhasil ditambahkan.');
    }

    public function updateProduk(Request $request, Produk $produk): RedirectResponse
    {
        $validated = $request->validate([
            'nama_produk' => ['required', 'string', 'max:150'],
            'kategori' => ['nullable', 'string', 'max:80'],
            'bahan' => ['nullable', 'string', 'max:150'],
            'gsm' => ['nullable', 'integer', 'min:50', 'max:600'],
            'deskripsi_singkat' => ['nullable', 'string', 'max:400'],
            'harga_dasar' => ['required', 'integer', 'min:1000'],
            'badge' => ['nullable', 'string', 'max:50'],
            'aktif' => ['nullable', 'boolean'],
            'gambar' => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:5120'],
        ]);

        $data = [
            'nama_produk' => $validated['nama_produk'],
            'harga_dasar' => (int) $validated['harga_dasar'],
            'badge' => $validated['badge'] ?? null,
            'aktif' => $request->boolean('aktif'),
        ];

        foreach (['kategori', 'bahan', 'gsm', 'deskripsi_singkat'] as $field) {
            if (array_key_exists($field, $validated) && $validated[$field] !== null) {
                $data[$field] = $validated[$field];
            }
        }

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('produk', 'public');
        }

        $produk->update($data);

        return back()->with('sukses', 'Produk berhasil diperbarui.');
    }

    public function destroyProduk(Produk $produk): RedirectResponse
    {
        if ($produk->pesanan()->exists()) {
            return back()->withErrors([
                'produk' => 'Produk tidak dapat dihapus karena sudah dipakai pada pesanan. Nonaktifkan status aktif sebagai gantinya.',
            ]);
        }

        $produk->delete();

        return back()->with('sukses', 'Produk berhasil dihapus.');
    }

    public function storeClipart(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:80'],
            'berkas' => ['required', 'file', 'mimes:svg,png', 'max:2048'],
        ]);

        $path = $request->file('berkas')->store('clipart', 'public');

        Clipart::query()->create([
            'nama' => $validated['nama'],
            'berkas' => 'storage/' . $path,
            'aktif' => true,
        ]);

        return back()->with('sukses', 'Clip art baru berhasil ditambahkan.');
    }

    public function destroyClipart(Clipart $clipart): RedirectResponse
    {
        $clipart->delete();

        return back()->with('sukses', 'Clip art berhasil dihapus.');
    }

    public function updateTahapan(Request $request, TahapanProduksi $tahapan): RedirectResponse
    {
        $validated = $request->validate([
            'nama_tahapan' => ['required', 'string', 'max:80'],
        ]);

        $tahapan->update(['nama_tahapan' => $validated['nama_tahapan']]);

        return back()->with('sukses', 'Nama tahapan berhasil diperbarui.');
    }
}
