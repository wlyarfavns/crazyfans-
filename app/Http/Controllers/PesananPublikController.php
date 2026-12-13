<?php

namespace App\Http\Controllers;

use App\Models\Desain;
use App\Models\Pelanggan;
use App\Models\Pengaturan;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\RiwayatTahapan;
use App\Models\TahapanProduksi;
use App\Services\OrderCodeGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PesananPublikController extends Controller
{
    public function create(Request $request): View
    {
        $produkList = Produk::query()->where('aktif', true)->orderBy('id')->get();
        $selectedId = $request->integer('produk');
        $selectedProduk = $produkList->firstWhere('id', $selectedId) ?? $produkList->first();

        $sessionKey = $request->session()->get('desain_session_key');
        $editorDesain = $sessionKey
            ? Desain::query()->where('session_key', $sessionKey)->whereNull('id_pesanan')->get()
            : collect();

        return view('public.pesan', compact('produkList', 'selectedProduk', 'editorDesain'));
    }

    public function store(Request $request, OrderCodeGenerator $codeGenerator): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:120'],
            'nomor_telepon' => ['required', 'string', 'max:30'],
            'id_produk' => ['required', 'integer', 'exists:produk,id'],
            'jumlah' => ['required', 'integer', 'min:1', 'max:10000'],
            'ukuran' => ['required', 'array'],
            'ukuran.*' => ['nullable', 'integer', 'min:0', 'max:10000'],
            'sumber_desain' => ['required', 'in:editor,unggah'],
            'berkas_desain' => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:5120'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'nomor_telepon.required' => 'Nomor WhatsApp wajib diisi.',
            'id_produk.required' => 'Pilih produk terlebih dahulu.',
            'jumlah.required' => 'Jumlah pesanan wajib diisi.',
            'jumlah.min' => 'Jumlah pesanan minimal 1 pcs.',
            'berkas_desain.mimes' => 'Berkas desain harus berformat JPG atau PNG.',
            'berkas_desain.max' => 'Ukuran berkas desain maksimal 5 MB.',
        ]);

        $ukuranFiltered = [];
        $totalUkuran = 0;
        foreach ($validated['ukuran'] as $size => $qty) {
            $q = (int) ($qty ?? 0);
            if ($q > 0) {
                $ukuranFiltered[$size] = $q;
                $totalUkuran += $q;
            }
        }

        if ($totalUkuran !== (int) $validated['jumlah']) {
            return back()
                ->withInput()
                ->withErrors(['ukuran' => 'Total rincian ukuran (' . $totalUkuran . ') harus sama dengan jumlah pesanan (' . $validated['jumlah'] . ').']);
        }

        $sessionKey = $request->session()->get('desain_session_key');
        if ($validated['sumber_desain'] === 'editor') {
            $hasEditor = $sessionKey && Desain::query()->where('session_key', $sessionKey)->whereNull('id_pesanan')->exists();
            if (! $hasEditor) {
                return back()
                    ->withInput()
                    ->withErrors(['sumber_desain' => 'Belum ada desain dari editor. Buat desain dulu atau pilih unggah berkas.']);
            }
        }

        if ($validated['sumber_desain'] === 'unggah' && ! $request->hasFile('berkas_desain')) {
            return back()
                ->withInput()
                ->withErrors(['berkas_desain' => 'Unggah berkas desain JPG/PNG maksimal 5 MB.']);
        }

        $pesanan = DB::transaction(function () use ($validated, $ukuranFiltered, $request, $sessionKey, $codeGenerator) {
            $produk = Produk::query()->findOrFail($validated['id_produk']);
            $tahapAwal = TahapanProduksi::query()->orderBy('urutan')->first();

            $pelanggan = Pelanggan::query()->create([
                'nama' => $validated['nama'],
                'nomor_telepon' => $validated['nomor_telepon'],
            ]);

            $kode = $codeGenerator->generate();
            $totalTagihan = (int) $validated['jumlah'] * (int) $produk->harga_dasar;

            $pesanan = Pesanan::query()->create([
                'kode_pesanan' => $kode,
                'id_pelanggan' => $pelanggan->id,
                'id_produk' => $produk->id,
                'jumlah' => (int) $validated['jumlah'],
                'ukuran' => $ukuranFiltered,
                'catatan' => $validated['catatan'] ?? null,
                'sumber_pesanan' => 'web',
                'total_tagihan' => $totalTagihan,
                'status_pembayaran' => 'belum_bayar',
                'id_tahapan_saat_ini' => $tahapAwal?->id,
            ]);

            if ($tahapAwal) {
                RiwayatTahapan::query()->create([
                    'id_pesanan' => $pesanan->id,
                    'id_tahapan' => $tahapAwal->id,
                    'catatan' => 'Pesanan masuk lewat formulir web',
                    'waktu' => now(),
                ]);
            }

            if ($validated['sumber_desain'] === 'editor' && $sessionKey) {
                Desain::query()
                    ->where('session_key', $sessionKey)
                    ->whereNull('id_pesanan')
                    ->update(['id_pesanan' => $pesanan->id]);
            } elseif ($request->hasFile('berkas_desain')) {
                $path = $request->file('berkas_desain')->store('desain/unggahan', 'public');
                Desain::query()->create([
                    'id_pesanan' => $pesanan->id,
                    'tampak' => 'depan',
                    'warna_kaos' => '#14161C',
                    'data_json' => null,
                    'berkas_pratinjau' => $path,
                    'sumber' => 'unggah',
                ]);
            }

            return $pesanan;
        });

        return redirect()->route('pesan.sukses', ['kode' => $pesanan->kode_pesanan]);
    }

    public function sukses(string $kode): View
    {
        $pesanan = Pesanan::query()
            ->with(['pelanggan', 'produk', 'desain', 'tahapanSaatIni'])
            ->where('kode_pesanan', strtoupper($kode))
            ->firstOrFail();

        $waLink = Pengaturan::ambil('whatsapp_link', config('crazyfans.whatsapp_link'));
        $pesanWa = urlencode("Halo Crazyfans, saya sudah membuat pesanan dengan kode {$pesanan->kode_pesanan} ({$pesanan->produk->nama_produk}, {$pesanan->jumlah} pcs). Mohon konfirmasi harga final dan DP.");

        return view('public.pesan-sukses', compact('pesanan', 'waLink', 'pesanWa'));
    }

    public function lacak(Request $request, ?string $kode = null): View
    {
        $kodeInput = strtoupper(trim($kode ?? $request->string('kode')->toString()));
        $pesanan = null;
        $tidakDitemukan = false;
        $tahapan = TahapanProduksi::query()->orderBy('urutan')->get();

        if ($kodeInput !== '') {
            $pesanan = Pesanan::query()
                ->with(['pelanggan', 'produk', 'pembayaran', 'desain', 'tahapanSaatIni', 'riwayatTahapan.tahapan'])
                ->where('kode_pesanan', $kodeInput)
                ->first();

            if (! $pesanan) {
                $tidakDitemukan = true;
            }
        }

        return view('public.lacak', compact('kodeInput', 'pesanan', 'tidakDitemukan', 'tahapan'));
    }
}
