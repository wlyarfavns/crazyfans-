<?php

namespace App\Http\Controllers;

use App\Models\LamaranKerja;
use App\Models\LowonganKerja;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KarirController extends Controller
{
    public function index(): View
    {
        $lowongan = LowonganKerja::query()
            ->where('aktif', true)
            ->orderBy('id')
            ->get();

        return view('public.karir', compact('lowongan'));
    }

    public function lamar(string $slug): View
    {
        $lowongan = LowonganKerja::query()
            ->where('slug', $slug)
            ->where('aktif', true)
            ->firstOrFail();

        return view('public.karir-lamar', compact('lowongan'));
    }

    public function submit(Request $request, string $slug): RedirectResponse
    {
        $lowongan = LowonganKerja::query()
            ->where('slug', $slug)
            ->where('aktif', true)
            ->firstOrFail();

        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'jenis_kelamin' => ['nullable', 'in:Laki-laki,Perempuan'],
            'tempat_lahir' => ['nullable', 'string', 'max:100'],
            'tahun_lahir' => ['nullable', 'digits:4'],
            'alamat_lengkap' => ['nullable', 'string', 'max:1000'],
            'negara' => ['nullable', 'string', 'max:80'],
            'kab_kota' => ['nullable', 'string', 'max:120'],
            'kelurahan' => ['nullable', 'string', 'max:120'],
            'nomor_wa' => ['required', 'string', 'max:30'],
            'skills' => ['nullable', 'array'],
            'skills.*' => ['string', 'max:80'],
            'perusahaan_terakhir' => ['nullable', 'string', 'max:255'],
            'posisi_terakhir' => ['nullable', 'string', 'max:255'],
            'alasan_resign' => ['nullable', 'string', 'max:1000'],
            'gaji_terakhir' => ['nullable', 'integer', 'min:0'],
            'gaji_diharapkan' => ['nullable', 'integer', 'min:0'],
            'lokasi_penempatan' => ['nullable', 'string', 'max:150'],
            'berkas_cv' => ['nullable', 'file', 'mimes:doc,docx,pdf,jpg,jpeg', 'max:2048'],
            'berkas_pendukung' => ['nullable', 'file', 'mimes:doc,docx,pdf,jpg,jpeg', 'max:2048'],
        ]);

        $cvPath = null;
        if ($request->hasFile('berkas_cv')) {
            $cvPath = $request->file('berkas_cv')->store('lamaran/cv', 'public');
        }

        $pendukungPath = null;
        if ($request->hasFile('berkas_pendukung')) {
            $pendukungPath = $request->file('berkas_pendukung')->store('lamaran/pendukung', 'public');
        }

        LamaranKerja::create([
            'id_lowongan' => $lowongan->id,
            'nama_lengkap' => $validated['nama_lengkap'],
            'jenis_kelamin' => $validated['jenis_kelamin'] ?? null,
            'tempat_lahir' => $validated['tempat_lahir'] ?? null,
            'tahun_lahir' => $validated['tahun_lahir'] ?? null,
            'alamat_lengkap' => $validated['alamat_lengkap'] ?? null,
            'negara' => $validated['negara'] ?? 'Indonesia',
            'kab_kota' => $validated['kab_kota'] ?? null,
            'kelurahan' => $validated['kelurahan'] ?? null,
            'nomor_wa' => $validated['nomor_wa'],
            'skills' => $validated['skills'] ?? [],
            'perusahaan_terakhir' => $validated['perusahaan_terakhir'] ?? null,
            'posisi_terakhir' => $validated['posisi_terakhir'] ?? null,
            'alasan_resign' => $validated['alasan_resign'] ?? null,
            'gaji_terakhir' => $validated['gaji_terakhir'] ?? 0,
            'gaji_diharapkan' => $validated['gaji_diharapkan'] ?? 0,
            'lokasi_penempatan' => $validated['lokasi_penempatan'] ?? null,
            'berkas_cv' => $cvPath,
            'berkas_pendukung' => $pendukungPath,
            'status' => 'baru',
        ]);

        return redirect()
            ->route('karir.index')
            ->with('sukses_lamaran', 'Lamaran Anda untuk posisi ' . $lowongan->judul . ' berhasil dikirim. Tim kami akan menghubungi Anda melalui WhatsApp.');
    }
}
