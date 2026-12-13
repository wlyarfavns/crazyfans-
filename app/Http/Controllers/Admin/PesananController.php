<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\RiwayatTahapan;
use App\Models\TahapanProduksi;
use App\Services\OrderCodeGenerator;
use App\Services\PaymentService;
use App\Services\ProductionStageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use InvalidArgumentException;

class PesananController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim($request->string('q')->toString());
        $status = $request->string('status')->toString();
        $tahapId = $request->integer('tahap');
        $batal = $request->boolean('batal');

        $query = Pesanan::query()->with(['pelanggan', 'produk', 'tahapanSaatIni'])->latest('id');

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('kode_pesanan', 'like', "%{$q}%")
                    ->orWhereHas('pelanggan', function ($p) use ($q) {
                        $p->where('nama', 'like', "%{$q}%")
                            ->orWhere('nomor_telepon', 'like', "%{$q}%");
                    });
            });
        }

        if ($status !== '' && in_array($status, ['belum_bayar', 'dp', 'lunas'], true)) {
            $query->where('status_pembayaran', $status);
        }

        if ($tahapId > 0) {
            $query->where('id_tahapan_saat_ini', $tahapId);
        }

        if ($batal) {
            $query->whereNotNull('dibatalkan_pada');
        }

        $pesanan = $query->paginate(12)->withQueryString();
        $tahapan = TahapanProduksi::query()->orderBy('urutan')->get();

        return view('admin.pesanan.index', compact('pesanan', 'tahapan', 'q', 'status', 'tahapId', 'batal'));
    }

    public function create(): View
    {
        $produkList = Produk::query()->where('aktif', true)->orderBy('id')->get();

        return view('admin.pesanan.create', compact('produkList'));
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
            'total_tagihan' => ['nullable', 'integer', 'min:0'],
            'catatan' => ['nullable', 'string', 'max:1000'],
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

        $pesanan = DB::transaction(function () use ($validated, $ukuranFiltered, $codeGenerator) {
            $produk = Produk::query()->findOrFail($validated['id_produk']);
            $tahapAwal = TahapanProduksi::query()->orderBy('urutan')->first();

            $pelanggan = Pelanggan::query()->create([
                'nama' => $validated['nama'],
                'nomor_telepon' => $validated['nomor_telepon'],
            ]);

            $total = isset($validated['total_tagihan']) && $validated['total_tagihan'] > 0
                ? (int) $validated['total_tagihan']
                : (int) $validated['jumlah'] * (int) $produk->harga_dasar;

            $pesanan = Pesanan::query()->create([
                'kode_pesanan' => $codeGenerator->generate(),
                'id_pelanggan' => $pelanggan->id,
                'id_produk' => $produk->id,
                'jumlah' => (int) $validated['jumlah'],
                'ukuran' => $ukuranFiltered,
                'catatan' => $validated['catatan'] ?? null,
                'sumber_pesanan' => 'whatsapp',
                'total_tagihan' => $total,
                'status_pembayaran' => 'belum_bayar',
                'id_tahapan_saat_ini' => $tahapAwal?->id,
            ]);

            if ($tahapAwal) {
                RiwayatTahapan::query()->create([
                    'id_pesanan' => $pesanan->id,
                    'id_tahapan' => $tahapAwal->id,
                    'catatan' => 'Pesanan WhatsApp dicatat admin',
                    'waktu' => now(),
                ]);
            }

            return $pesanan;
        });

        return redirect()
            ->route('admin.pesanan.show', $pesanan)
            ->with('sukses', "Pesanan WhatsApp {$pesanan->kode_pesanan} berhasil ditambahkan.");
    }

    public function show(Pesanan $pesanan, ProductionStageService $stageService): View
    {
        $pesanan->load(['pelanggan', 'produk', 'pembayaran', 'desain', 'tahapanSaatIni', 'riwayatTahapan.tahapan']);
        $tahapan = TahapanProduksi::query()->orderBy('urutan')->get();

        $stageStatus = $tahapan->map(function ($t) use ($pesanan, $stageService) {
            [$allowed, $reason] = $stageService->canMoveTo($pesanan, $t);

            return [
                'model' => $t,
                'allowed' => $allowed,
                'reason' => $reason,
            ];
        });

        return view('admin.pesanan.show', compact('pesanan', 'tahapan', 'stageStatus'));
    }

    public function update(Request $request, Pesanan $pesanan, PaymentService $paymentService): RedirectResponse
    {
        $validated = $request->validate([
            'total_tagihan' => ['required', 'integer', 'min:0'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ]);

        $pesanan->update([
            'total_tagihan' => (int) $validated['total_tagihan'],
            'catatan' => $validated['catatan'] ?? null,
        ]);

        $paymentService->syncStatus($pesanan);

        return back()->with('sukses', 'Data pesanan berhasil diperbarui.');
    }

    public function catatPembayaran(Request $request, Pesanan $pesanan, PaymentService $paymentService): RedirectResponse
    {
        $validated = $request->validate([
            'jenis' => ['required', 'in:dp,pelunasan'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'tanggal' => ['required', 'date'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $paymentService->record(
                $pesanan,
                $validated['jenis'],
                (int) $validated['jumlah'],
                $validated['tanggal'],
                $validated['catatan'] ?? null
            );
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['pembayaran' => $e->getMessage()]);
        }

        return back()->with('sukses', 'Pembayaran berhasil dicatat.');
    }

    public function ubahTahap(Request $request, Pesanan $pesanan, ProductionStageService $stageService): RedirectResponse
    {
        $validated = $request->validate([
            'id_tahapan' => ['required', 'integer', 'exists:tahapan_produksi,id'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        $target = TahapanProduksi::query()->findOrFail($validated['id_tahapan']);

        try {
            $stageService->moveTo($pesanan, $target, $validated['catatan'] ?? null);
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['tahapan' => $e->getMessage()]);
        }

        return back()->with('sukses', "Tahap produksi diperbarui ke {$target->nama_tahapan}.");
    }

    public function batalkan(Pesanan $pesanan): RedirectResponse
    {
        if ($pesanan->dibatalkan_pada !== null) {
            return back()->withErrors(['batal' => 'Pesanan ini sudah dibatalkan.']);
        }

        $pesanan->update(['dibatalkan_pada' => now()]);

        return back()->with('sukses', "Pesanan {$pesanan->kode_pesanan} telah dibatalkan.");
    }
}
