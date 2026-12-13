<?php

namespace App\Services;

use App\Models\DokumenPengetahuan;
use App\Models\LogChat;
use App\Models\Pengaturan;
use App\Models\Pesanan;
use Illuminate\Support\Facades\Http;
use Throwable;

class ChatbotService
{
    public function ask(string $pertanyaan): array
    {
        $pertanyaan = trim($pertanyaan);

        if (preg_match('/\b(CF-\d{4})\b/i', $pertanyaan, $matches)) {
            $kode = strtoupper($matches[1]);
            $pesanan = Pesanan::query()
                ->with(['tahapanSaatIni', 'pembayaran'])
                ->where('kode_pesanan', $kode)
                ->first();

            if (! $pesanan) {
                $jawaban = "Pesanan dengan kode {$kode} tidak ditemukan. Periksa kembali kode pesanan Anda atau hubungi admin kami.";
                $this->log($pertanyaan, $jawaban, 1.0, ['Cek Status Pesanan'], false);

                return [
                    'jawaban' => $jawaban,
                    'skor' => 1.0,
                    'sumber' => 'database',
                    'dokumen_terpakai' => ['Cek Status Pesanan'],
                    'dialihkan_ke_admin' => false,
                ];
            }

            $tahap = $pesanan->dibatalkan_pada
                ? 'Dibatalkan'
                : ($pesanan->tahapanSaatIni?->nama_tahapan ?? 'Menunggu');
            $sisa = number_format($pesanan->sisa_tagihan, 0, ',', '.');
            $statusBayar = $pesanan->label_status_pembayaran;
            $jawaban = "Status pesanan {$kode}: tahap {$tahap}. Pembayaran: {$statusBayar} (sisa tagihan Rp {$sisa}).";

            $this->log($pertanyaan, $jawaban, 1.0, [$kode], false);

            return [
                'jawaban' => $jawaban,
                'skor' => 1.0,
                'sumber' => 'database',
                'dokumen_terpakai' => [$kode],
                'dialihkan_ke_admin' => false,
            ];
        }

        $wa = Pengaturan::ambil('whatsapp', config('crazyfans.whatsapp'));
        $waLink = Pengaturan::ambil('whatsapp_link', config('crazyfans.whatsapp_link'));
        $fallback = "Maaf, informasi itu belum tersedia. Silakan hubungi admin kami di WhatsApp {$wa}.";

        try {
            $response = Http::timeout(10)
                ->withHeaders(['X-Internal-Token' => (string) config('crazyfans.rag_token')])
                ->post(rtrim((string) config('crazyfans.rag_url'), '/') . '/search-answer', [
                    'question' => $pertanyaan,
                ]);

            if (! $response->successful()) {
                $this->log($pertanyaan, $fallback, 0.0, [], true);

                return [
                    'jawaban' => $fallback,
                    'skor' => 0.0,
                    'sumber' => 'fallback',
                    'dokumen_terpakai' => [],
                    'dialihkan_ke_admin' => true,
                    'whatsapp_link' => $waLink,
                ];
            }

            $data = $response->json();
            $skor = isset($data['score']) ? (float) $data['score'] : 0.0;
            $threshold = (float) config('crazyfans.rag_threshold', 0.55);
            $dokumen = is_array($data['sources'] ?? null) ? $data['sources'] : [];
            $jawaban = trim((string) ($data['answer'] ?? ''));

            if ($jawaban === '' || $skor < $threshold) {
                $this->log($pertanyaan, $fallback, $skor, $dokumen, true);

                return [
                    'jawaban' => $fallback,
                    'skor' => $skor,
                    'sumber' => 'fallback',
                    'dokumen_terpakai' => $dokumen,
                    'dialihkan_ke_admin' => true,
                    'whatsapp_link' => $waLink,
                ];
            }

            $this->log($pertanyaan, $jawaban, $skor, $dokumen, false);

            return [
                'jawaban' => $jawaban,
                'skor' => $skor,
                'sumber' => 'rag',
                'dokumen_terpakai' => $dokumen,
                'dialihkan_ke_admin' => false,
            ];
        } catch (Throwable) {
            $this->log($pertanyaan, $fallback, 0.0, [], true);

            return [
                'jawaban' => $fallback,
                'skor' => 0.0,
                'sumber' => 'fallback',
                'dokumen_terpakai' => [],
                'dialihkan_ke_admin' => true,
                'whatsapp_link' => $waLink,
            ];
        }
    }

    public function reindex(): array
    {
        $dokumen = DokumenPengetahuan::query()
            ->orderBy('id')
            ->get(['id', 'judul', 'kategori', 'isi'])
            ->toArray();

        try {
            $response = Http::timeout(60)
                ->withHeaders(['X-Internal-Token' => (string) config('crazyfans.rag_token')])
                ->post(rtrim((string) config('crazyfans.rag_url'), '/') . '/reindex', [
                    'documents' => $dokumen,
                ]);

            if ($response->successful()) {
                Pengaturan::simpan('rag_last_reindex', now()->toDateTimeString());
                Pengaturan::simpan('rag_last_status', 'berhasil');

                return [
                    'ok' => true,
                    'pesan' => 'Indeks basis pengetahuan berhasil diperbarui (' . count($dokumen) . ' dokumen).',
                    'data' => $response->json(),
                ];
            }

            Pengaturan::simpan('rag_last_status', 'gagal');

            return [
                'ok' => false,
                'pesan' => 'Layanan RAG menolak permintaan pembaruan indeks.',
            ];
        } catch (Throwable) {
            Pengaturan::simpan('rag_last_status', 'gagal');

            return [
                'ok' => false,
                'pesan' => 'Layanan RAG Flask belum aktif di ' . config('crazyfans.rag_url') . '.',
            ];
        }
    }

    private function log(string $pertanyaan, string $jawaban, ?float $skor, array $dokumen, bool $dialihkan): void
    {
        LogChat::query()->create([
            'pertanyaan' => $pertanyaan,
            'jawaban' => $jawaban,
            'skor' => $skor,
            'dokumen_terpakai' => $dokumen,
            'dialihkan_ke_admin' => $dialihkan,
            'waktu' => now(),
        ]);
    }
}
