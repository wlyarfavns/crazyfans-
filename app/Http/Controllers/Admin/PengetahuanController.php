<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DokumenPengetahuan;
use App\Models\Pengaturan;
use App\Services\ChatbotService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PengetahuanController extends Controller
{
    public const KATEGORI = [
        'FAQ pemesanan',
        'Daftar harga & bahan',
        'Ketentuan desain',
        'Kebijakan pembayaran & pengiriman',
        'Tanya jawab pilihan',
    ];

    public function index(Request $request): View
    {
        $q = trim($request->string('q')->toString());
        $kategori = trim($request->string('kategori')->toString());

        $query = DokumenPengetahuan::query()->orderBy('kategori')->orderBy('id');

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('judul', 'like', "%{$q}%")
                    ->orWhere('isi', 'like', "%{$q}%");
            });
        }

        if ($kategori !== '' && $kategori !== 'Semua') {
            $query->where('kategori', $kategori);
        }

        $dokumen = $query->paginate(8)->withQueryString();
        $lastReindex = Pengaturan::ambil('rag_last_reindex');
        $lastStatus = Pengaturan::ambil('rag_last_status');
        $kategoriList = self::KATEGORI;

        return view('admin.pengetahuan.index', compact('dokumen', 'lastReindex', 'lastStatus', 'kategoriList', 'q', 'kategori'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:200'],
            'kategori' => ['required', 'string', 'max:100'],
            'isi' => ['required', 'string'],
        ]);

        DokumenPengetahuan::query()->create([
            'judul' => $validated['judul'],
            'kategori' => $validated['kategori'],
            'isi' => $validated['isi'],
            'diperbarui' => now(),
        ]);

        return back()->with('sukses', 'Dokumen basis pengetahuan berhasil ditambahkan. Klik Perbarui Indeks agar dipakai chatbot.');
    }

    public function update(Request $request, DokumenPengetahuan $pengetahuan): RedirectResponse
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:200'],
            'kategori' => ['required', 'string', 'max:100'],
            'isi' => ['required', 'string'],
        ]);

        $pengetahuan->update([
            'judul' => $validated['judul'],
            'kategori' => $validated['kategori'],
            'isi' => $validated['isi'],
            'diperbarui' => now(),
        ]);

        return back()->with('sukses', 'Dokumen berhasil diperbarui. Klik Perbarui Indeks agar dipakai chatbot.');
    }

    public function destroy(DokumenPengetahuan $pengetahuan): RedirectResponse
    {
        $pengetahuan->delete();

        return back()->with('sukses', 'Dokumen berhasil dihapus.');
    }

    public function reindex(ChatbotService $chatbot): RedirectResponse
    {
        $hasil = $chatbot->reindex();

        if ($hasil['ok']) {
            return back()->with('sukses', $hasil['pesan']);
        }

        return back()->withErrors(['reindex' => $hasil['pesan']]);
    }
}
