<?php

namespace App\Http\Controllers;

use App\Models\Clipart;
use App\Models\Desain;
use App\Models\Produk;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DesainController extends Controller
{
    public function index(Request $request): View
    {
        $produkList = Produk::query()->where('aktif', true)->orderBy('id')->get();
        $selectedSlug = $request->string('produk')->toString();
        $selectedProduk = $produkList->firstWhere('slug', $selectedSlug) ?? $produkList->first();
        $cliparts = Clipart::query()->where('aktif', true)->orderBy('id')->get();

        $sessionKey = $request->session()->get('desain_session_key');
        if (! $sessionKey) {
            $sessionKey = (string) Str::uuid();
            $request->session()->put('desain_session_key', $sessionKey);
        }

        $existing = Desain::query()
            ->where('session_key', $sessionKey)
            ->whereNull('id_pesanan')
            ->get()
            ->keyBy('tampak');

        return view('public.desain', compact('produkList', 'selectedProduk', 'cliparts', 'existing'));
    }

    public function simpan(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'warna_kaos' => ['required', 'string', 'max:30'],
            'front_json' => ['nullable', 'string'],
            'back_json' => ['nullable', 'string'],
            'front_preview' => ['nullable', 'string'],
            'back_preview' => ['nullable', 'string'],
            'produk_id' => ['nullable', 'integer', 'exists:produk,id'],
            'ukuran' => ['nullable', 'string', 'max:10'],
        ]);

        $sessionKey = $request->session()->get('desain_session_key');
        if (! $sessionKey) {
            $sessionKey = (string) Str::uuid();
            $request->session()->put('desain_session_key', $sessionKey);
        }

        $savedIds = [];
        foreach (['depan' => 'front', 'belakang' => 'back'] as $tampak => $prefix) {
            $json = $validated[$prefix . '_json'] ?? null;
            $previewData = $validated[$prefix . '_preview'] ?? null;

            $previewPath = $this->storeBase64Image($previewData);

            $desain = Desain::query()->updateOrCreate(
                [
                    'session_key' => $sessionKey,
                    'id_pesanan' => null,
                    'tampak' => $tampak,
                ],
                [
                    'warna_kaos' => $validated['warna_kaos'],
                    'data_json' => $json,
                    'berkas_pratinjau' => $previewPath ?? Desain::query()
                        ->where('session_key', $sessionKey)
                        ->whereNull('id_pesanan')
                        ->where('tampak', $tampak)
                        ->value('berkas_pratinjau'),
                    'sumber' => 'editor',
                ]
            );

            $savedIds[$tampak] = $desain->id;
        }

        $redirectUrl = route('pesan.create', array_filter([
            'produk' => $validated['produk_id'] ?? null,
            'sumber_desain' => 'editor',
        ]));

        return response()->json([
            'ok' => true,
            'ids' => $savedIds,
            'redirect' => $redirectUrl,
        ]);
    }

    public function uploadAset(Request $request): JsonResponse
    {
        $request->validate([
            'gambar' => ['required', 'file', 'mimes:jpg,jpeg,png', 'max:5120'],
        ], [
            'gambar.required' => 'Pilih berkas gambar terlebih dahulu.',
            'gambar.mimes' => 'Format gambar harus JPG atau PNG.',
            'gambar.max' => 'Ukuran gambar maksimal 5 MB.',
        ]);

        $path = $request->file('gambar')->store('desain/aset', 'public');

        return response()->json([
            'ok' => true,
            'url' => Storage::disk('public')->url($path),
            'path' => $path,
        ]);
    }

    private function storeBase64Image(?string $dataUrl): ?string
    {
        if (! $dataUrl || ! str_starts_with($dataUrl, 'data:image/png;base64,')) {
            return null;
        }

        $raw = base64_decode(substr($dataUrl, strlen('data:image/png;base64,')), true);
        if ($raw === false || strlen($raw) > 5 * 1024 * 1024) {
            return null;
        }

        $filename = 'desain/pratinjau/' . Str::uuid() . '.png';
        Storage::disk('public')->put($filename, $raw);

        return $filename;
    }
}
