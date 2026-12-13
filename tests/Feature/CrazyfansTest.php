<?php

namespace Tests\Feature;

use App\Models\DokumenPengetahuan;
use App\Models\Pengguna;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\TahapanProduksi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CrazyfansTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_public_pages_render(): void
    {
        $this->get('/')->assertOk()->assertSee('Rancang Kaosmu');
        $this->get('/produk')->assertOk();
        $this->get('/produk?q=Combed')->assertOk()->assertSee('Combed');
        $this->get('/cara-order')->assertOk()->assertSee('Cara Pemesanan');
        $this->get('/faq')->assertOk()->assertSee('Pertanyaan yang Sering Diajukan');
        $this->get('/hubungi-kami')->assertOk()->assertSee('WhatsApp Admin');
        $this->get('/desain')->assertOk();
        $this->get('/pesan')->assertOk();
        $this->get('/lacak')->assertOk();
        $this->get('/admin/login')->assertOk();
    }

    public function test_bb01_admin_login_valid_and_invalid(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');

        $this->post('/admin/login', [
            'email' => config('crazyfans.admin_email'),
            'password' => 'salah-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();

        $this->post('/admin/login', [
            'email' => config('crazyfans.admin_email'),
            'password' => config('crazyfans.admin_password'),
        ])->assertRedirect('/admin');

        $this->assertAuthenticated();
    }

    public function test_bb02_bb03_web_order_and_validation(): void
    {
        Storage::fake('public');
        $produk = Produk::query()->first();

        $this->post('/pesan', [])->assertSessionHasErrors(['nama', 'nomor_telepon', 'id_produk', 'jumlah']);

        $pngBytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
        $file = UploadedFile::fake()->createWithContent('desain.png', $pngBytes);

        $response = $this->post('/pesan', [
            'nama' => 'Rina Putri',
            'nomor_telepon' => '081299998888',
            'id_produk' => $produk->id,
            'jumlah' => 10,
            'ukuran' => ['S' => 2, 'M' => 4, 'L' => 4],
            'sumber_desain' => 'unggah',
            'berkas_desain' => $file,
            'catatan' => 'Kaos acara kampus',
        ]);

        $pesanan = Pesanan::query()->latest('id')->first();
        $this->assertNotNull($pesanan);
        $this->assertEquals('web', $pesanan->sumber_pesanan);
        $this->assertEquals('belum_bayar', $pesanan->status_pembayaran);
        $response->assertRedirect(route('pesan.sukses', $pesanan->kode_pesanan));
    }

    public function test_bb04_bb05_bb06_bb07_admin_order_payment_and_stage_rules(): void
    {
        $admin = Pengguna::query()->first();
        $produk = Produk::query()->first();

        $this->actingAs($admin)->post('/admin/pesanan', [
            'nama' => 'Andi Wijaya',
            'nomor_telepon' => '085511112222',
            'id_produk' => $produk->id,
            'jumlah' => 10,
            'ukuran' => ['M' => 5, 'L' => 5],
            'catatan' => 'Order WA',
        ])->assertRedirect();

        $pesanan = Pesanan::query()->latest('id')->first();
        $this->assertEquals('whatsapp', $pesanan->sumber_pesanan);

        $desain = TahapanProduksi::query()->where('urutan', 2)->first();
        $sablon = TahapanProduksi::query()->where('urutan', 3)->first();

        $this->actingAs($admin)->post(route('admin.pesanan.tahap', $pesanan), [
            'id_tahapan' => $desain->id,
        ])->assertRedirect();
        $this->assertEquals($desain->id, $pesanan->fresh()->id_tahapan_saat_ini);

        $this->actingAs($admin)->post(route('admin.pesanan.tahap', $pesanan), [
            'id_tahapan' => $sablon->id,
        ])->assertSessionHasErrors('tahapan');
        $this->assertEquals($desain->id, $pesanan->fresh()->id_tahapan_saat_ini);

        $total = $pesanan->total_tagihan;
        $dp = (int) floor($total / 2);
        $sisa = $total - $dp;

        $this->actingAs($admin)->post(route('admin.pesanan.pembayaran', $pesanan), [
            'jenis' => 'dp',
            'jumlah' => $total + 1000,
            'tanggal' => now()->toDateString(),
        ])->assertSessionHasErrors('pembayaran');

        $this->actingAs($admin)->post(route('admin.pesanan.pembayaran', $pesanan), [
            'jenis' => 'dp',
            'jumlah' => $dp,
            'tanggal' => now()->toDateString(),
        ])->assertRedirect();

        $pesanan->refresh();
        $this->assertEquals('dp', $pesanan->status_pembayaran);
        $this->assertEquals($sisa, $pesanan->sisa_tagihan);

        $this->actingAs($admin)->post(route('admin.pesanan.tahap', $pesanan), [
            'id_tahapan' => $sablon->id,
        ])->assertRedirect();
        $this->assertEquals($sablon->id, $pesanan->fresh()->id_tahapan_saat_ini);

        $this->actingAs($admin)->post(route('admin.pesanan.pembayaran', $pesanan), [
            'jenis' => 'pelunasan',
            'jumlah' => $sisa,
            'tanggal' => now()->toDateString(),
        ])->assertRedirect();

        $pesanan->refresh();
        $this->assertEquals('lunas', $pesanan->status_pembayaran);
        $this->assertEquals(0, $pesanan->sisa_tagihan);
    }

    public function test_bb08_lacak_valid_and_invalid(): void
    {
        $this->get('/lacak/CF-0001')->assertOk()->assertSee('CF-0001')->assertSee('Sablon');
        $this->get('/lacak/CF-9999')->assertOk()->assertSee('Pesanan tidak ditemukan');
    }

    public function test_bb09_bb10_knowledge_base_and_dashboard(): void
    {
        $admin = Pengguna::query()->first();

        $this->actingAs($admin)->get('/admin')->assertOk()->assertSee('Dashboard Produksi');
        $this->actingAs($admin)->get('/admin/pelanggan')->assertOk()->assertSee('Data Pelanggan');

        $this->actingAs($admin)->post('/admin/pengetahuan', [
            'judul' => 'Uji Dokumen',
            'kategori' => 'FAQ pemesanan',
            'isi' => 'Isi dokumen uji coba.',
        ])->assertRedirect();

        $this->assertTrue(DokumenPengetahuan::query()->where('judul', 'Uji Dokumen')->exists());

        Http::fake([
            '*/reindex' => Http::response(['ok' => true, 'chunks' => 9], 200),
        ]);

        $this->actingAs($admin)->post('/admin/pengetahuan/reindex')->assertSessionHas('sukses');
    }

    public function test_bb13_bb14_editor_save_and_upload_validation(): void
    {
        Storage::fake('public');

        $badFile = UploadedFile::fake()->create('script.php', 10, 'application/x-php');
        $this->postJson('/desain/upload-aset', ['gambar' => $badFile])
            ->assertStatus(422)
            ->assertJsonValidationErrors('gambar');

        $pngBytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
        $goodFile = UploadedFile::fake()->createWithContent('logo.png', $pngBytes);
        $this->postJson('/desain/upload-aset', ['gambar' => $goodFile])
            ->assertOk()
            ->assertJson(['ok' => true]);

        $png = 'data:image/png;base64,' . base64_encode(file_get_contents($goodFile->getRealPath()));
        $this->postJson('/desain/simpan', [
            'warna_kaos' => '#14161C',
            'front_json' => '{"objects":[]}',
            'back_json' => '{"objects":[]}',
            'front_preview' => $png,
            'back_preview' => $png,
        ])->assertOk()->assertJson(['ok' => true]);
    }

    public function test_chatbot_database_rag_and_fallback(): void
    {
        $resDb = $this->postJson('/api/chat', ['pesan' => 'Cek pesanan CF-0001']);
        $resDb->assertOk()->assertJson(['sumber' => 'database', 'dialihkan_ke_admin' => false]);

        Http::fake([
            '*/search-answer' => Http::sequence()
                ->push([
                    'answer' => 'Cotton Combed 30s mulai Rp 85.000/pcs.',
                    'score' => 0.88,
                    'sources' => ['Daftar Harga & Bahan Kaos'],
                ], 200)
                ->push([
                    'answer' => '',
                    'score' => 0.22,
                    'sources' => [],
                ], 200),
        ]);

        $resRag = $this->postJson('/api/chat', ['pesan' => 'Berapa harga combed 30s?']);
        $resRag->assertOk()->assertJson(['sumber' => 'rag', 'dialihkan_ke_admin' => false]);

        $resLow = $this->postJson('/api/chat', ['pesan' => 'Bagaimana cuaca hari ini?']);
        $resLow->assertOk()->assertJson(['sumber' => 'fallback', 'dialihkan_ke_admin' => true]);
    }

    public function test_whatsapp_links_sorting_and_safe_product_delete(): void
    {
        $url = \App\Models\Pengaturan::waUrl('Halo admin');
        $this->assertStringContainsString('https://wa.me/62', $url);
        $this->assertStringContainsString('Halo%20admin', $url);

        $this->get('/produk?sort=termurah')->assertOk()->assertSee('Totebag Kanvas Custom');
        $this->get('/faq?kategori=FAQ+pemesanan')->assertOk();

        $admin = Pengguna::query()->first();
        $usedProduk = Produk::query()->whereHas('pesanan')->first();
        $this->assertNotNull($usedProduk);

        $this->actingAs($admin)
            ->delete(route('admin.pengaturan.produk.destroy', $usedProduk))
            ->assertSessionHasErrors('produk');

        $this->assertDatabaseHas('produk', ['id' => $usedProduk->id]);
    }
}
