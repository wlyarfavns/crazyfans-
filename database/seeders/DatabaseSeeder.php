<?php

namespace Database\Seeders;

use App\Models\Clipart;
use App\Models\DokumenPengetahuan;
use App\Models\LogChat;
use App\Models\Pelanggan;
use App\Models\Pembayaran;
use App\Models\Pengaturan;
use App\Models\Pengguna;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\RiwayatTahapan;
use App\Models\TahapanProduksi;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Pengguna::query()->updateOrCreate(
            ['email' => config('crazyfans.admin_email')],
            [
                'nama' => 'Admin Crazyfans',
                'kata_sandi' => config('crazyfans.admin_password'),
            ]
        );

        Pengaturan::simpan('alamat', config('crazyfans.alamat'));
        Pengaturan::simpan('whatsapp', config('crazyfans.whatsapp'));
        Pengaturan::simpan('whatsapp_link', config('crazyfans.whatsapp_link'));
        Pengaturan::simpan('jam_layanan', '[ISI OLEH PEMILIK]');

        $stagesData = [
            ['nama_tahapan' => 'Menunggu', 'urutan' => 1],
            ['nama_tahapan' => 'Desain', 'urutan' => 2],
            ['nama_tahapan' => 'Sablon', 'urutan' => 3],
            ['nama_tahapan' => 'Jahit', 'urutan' => 4],
            ['nama_tahapan' => 'Finishing', 'urutan' => 5],
            ['nama_tahapan' => 'Selesai', 'urutan' => 6],
        ];

        $stages = [];
        foreach ($stagesData as $row) {
            $stages[$row['urutan']] = TahapanProduksi::query()->updateOrCreate(
                ['urutan' => $row['urutan']],
                ['nama_tahapan' => $row['nama_tahapan']]
            );
        }

        $warnaStandar = [
            ['nama' => 'Hitam', 'hex' => '#14161C'],
            ['nama' => 'Putih', 'hex' => '#F7F7F5'],
            ['nama' => 'Merah Maroon', 'hex' => '#7A1C24'],
            ['nama' => 'Navy', 'hex' => '#1E2A44'],
            ['nama' => 'Abu Misty', 'hex' => '#9CA3AF'],
            ['nama' => 'Krem', 'hex' => '#E8DFD1'],
        ];
        $ukuranStandar = ['S', 'M', 'L', 'XL', 'XXL', '3XL'];

        $produkList = [
            [
                'nama_produk' => 'Cotton Combed 24s',
                'slug' => 'cotton-combed-24s',
                'kategori' => 'Kaos',
                'bahan' => '100% Cotton Combed 24s',
                'gsm' => 185,
                'deskripsi_singkat' => 'Tebal pas dan tidak menerawang, cocok untuk sablon plastisol maupun DTF.',
                'harga_dasar' => 95000,
                'warna_tersedia' => $warnaStandar,
                'ukuran_tersedia' => $ukuranStandar,
                'badge' => 'Terlaris',
                'aktif' => true,
            ],
            [
                'nama_produk' => 'Cotton Combed 30s',
                'slug' => 'cotton-combed-30s',
                'kategori' => 'Kaos',
                'bahan' => '100% Cotton Combed 30s',
                'gsm' => 150,
                'deskripsi_singkat' => 'Ringan dan sejuk dipakai harian, nyaman untuk acara komunitas dan distro.',
                'harga_dasar' => 85000,
                'warna_tersedia' => $warnaStandar,
                'ukuran_tersedia' => $ukuranStandar,
                'badge' => 'Adem & Ringan',
                'aktif' => true,
            ],
            [
                'nama_produk' => 'Heavyweight Boxy 20s',
                'slug' => 'heavyweight-boxy-20s',
                'kategori' => 'Oversize',
                'bahan' => '100% Cotton Heavyweight 20s',
                'gsm' => 235,
                'deskripsi_singkat' => 'Potongan boxy streetwear dengan rib leher tebal dan jatuh yang tegas.',
                'harga_dasar' => 125000,
                'warna_tersedia' => $warnaStandar,
                'ukuran_tersedia' => ['M', 'L', 'XL', 'XXL'],
                'badge' => 'Baru',
                'aktif' => true,
            ],
            [
                'nama_produk' => 'Kaos Lengan Panjang 24s',
                'slug' => 'lengan-panjang-24s',
                'kategori' => 'Lengan Panjang',
                'bahan' => '100% Cotton Combed 24s',
                'gsm' => 185,
                'deskripsi_singkat' => 'Nyaman untuk kegiatan luar ruang maupun seragam komunitas.',
                'harga_dasar' => 110000,
                'warna_tersedia' => $warnaStandar,
                'ukuran_tersedia' => $ukuranStandar,
                'badge' => null,
                'aktif' => true,
            ],
            [
                'nama_produk' => 'Jaket Hoodie Fleece',
                'slug' => 'jaket-hoodie-fleece',
                'kategori' => 'Jaket',
                'bahan' => 'Cotton Fleece Premium',
                'gsm' => 280,
                'deskripsi_singkat' => 'Hoodie tebal dan lembut dengan kantong kanguru, cocok untuk sablon maupun bordir.',
                'harga_dasar' => 185000,
                'warna_tersedia' => $warnaStandar,
                'ukuran_tersedia' => ['M', 'L', 'XL', 'XXL', '3XL'],
                'badge' => 'Terlaris',
                'aktif' => true,
            ],
            [
                'nama_produk' => 'Jaket Coach Windbreaker',
                'slug' => 'jaket-coach-windbreaker',
                'kategori' => 'Jaket',
                'bahan' => 'Taslan / Parasut Premium',
                'gsm' => 160,
                'deskripsi_singkat' => 'Jaket kerah kancing snap tahan angin, pas untuk komunitas motor, band, dan event.',
                'harga_dasar' => 195000,
                'warna_tersedia' => $warnaStandar,
                'ukuran_tersedia' => ['M', 'L', 'XL', 'XXL'],
                'badge' => 'Jaket Band',
                'aktif' => true,
            ],
            [
                'nama_produk' => 'Kemeja PDH Bordir',
                'slug' => 'kemeja-pdh-bordir',
                'kategori' => 'Kemeja Bordir',
                'bahan' => 'American / Japan Drill',
                'gsm' => 210,
                'deskripsi_singkat' => 'Kemeja seragam kerja atau organisasi lengkap dengan dua saku dada dan bordir komputer.',
                'harga_dasar' => 145000,
                'warna_tersedia' => $warnaStandar,
                'ukuran_tersedia' => $ukuranStandar,
                'badge' => 'Bordir',
                'aktif' => true,
            ],
            [
                'nama_produk' => 'Polo Shirt Lacoste Bordir',
                'slug' => 'polo-shirt-bordir',
                'kategori' => 'Polo Bordir',
                'bahan' => 'Cotton Pique / Lacoste CVC',
                'gsm' => 220,
                'deskripsi_singkat' => 'Kaos berkerah rapi untuk seragam kantor, panitia, maupun komunitas dengan bordir dada.',
                'harga_dasar' => 115000,
                'warna_tersedia' => $warnaStandar,
                'ukuran_tersedia' => $ukuranStandar,
                'badge' => 'Bordir',
                'aktif' => true,
            ],
            [
                'nama_produk' => 'Bendera Kain Custom',
                'slug' => 'bendera-kain-custom',
                'kategori' => 'Bendera',
                'bahan' => 'Satin / TC / Polyester',
                'gsm' => 110,
                'deskripsi_singkat' => 'Cetak bendera komunitas, suporter, atau event dengan jahit neci keliling dan warna tajam.',
                'harga_dasar' => 75000,
                'warna_tersedia' => $warnaStandar,
                'ukuran_tersedia' => ['60x90', '90x120', '120x180', '150x225'],
                'badge' => 'Custom',
                'aktif' => true,
            ],
            [
                'nama_produk' => 'Totebag Kanvas Custom',
                'slug' => 'totebag-kanvas-custom',
                'kategori' => 'Aksesori',
                'bahan' => 'Kanvas Tebal Natural',
                'gsm' => 260,
                'deskripsi_singkat' => 'Totebag kuat untuk merchandise seminar, event kampus, maupun kebutuhan harian.',
                'harga_dasar' => 45000,
                'warna_tersedia' => $warnaStandar,
                'ukuran_tersedia' => ['30x40', '35x42'],
                'badge' => null,
                'aktif' => true,
            ],
        ];

        $produkModels = [];
        foreach ($produkList as $item) {
            $produkModels[$item['slug']] = Produk::query()->updateOrCreate(
                ['slug' => $item['slug']],
                $item
            );
        }

        $cliparts = [
            ['nama' => 'Bintang', 'berkas' => 'assets/clipart/star.svg'],
            ['nama' => 'Petir', 'berkas' => 'assets/clipart/bolt.svg'],
            ['nama' => 'Perisai', 'berkas' => 'assets/clipart/shield.svg'],
            ['nama' => 'Mahkota', 'berkas' => 'assets/clipart/crown.svg'],
            ['nama' => 'Lingkaran', 'berkas' => 'assets/clipart/circle.svg'],
        ];

        foreach ($cliparts as $c) {
            Clipart::query()->updateOrCreate(
                ['nama' => $c['nama']],
                ['berkas' => $c['berkas'], 'aktif' => true]
            );
        }

        $dokumenList = [
            [
                'judul' => 'Daftar Harga & Bahan Kaos',
                'kategori' => 'Daftar harga & bahan',
                'isi' => 'Harga contoh (ubah dari admin setelah diverifikasi pemilik): Cotton Combed 30s mulai Rp 85.000/pcs (ringan, adem, 150 gsm). Cotton Combed 24s mulai Rp 95.000/pcs (tebal pas, tidak menerawang, 185 gsm). Heavyweight Boxy 20s mulai Rp 125.000/pcs (235 gsm). Kaos Lengan Panjang 24s mulai Rp 110.000/pcs. Harga final dikonfirmasi admin sesuai jumlah dan jenis sablon.',
            ],
            [
                'judul' => 'Cara Memesan Kaos Custom',
                'kategori' => 'FAQ pemesanan',
                'isi' => 'Pelanggan dapat memesan langsung lewat formulir web di halaman Pesan. Jika belum memiliki desain, gunakan Editor Desain untuk merancang sisi depan dan belakang kaos lalu lampirkan ke pesanan. Setelah formulir dikirim, sistem menyimpan pesanan dan mengeluarkan kode pesanan seperti CF-0001 untuk pelacakan. Pelanggan juga dapat mengirim konfirmasi melalui WhatsApp Crazyfans.',
            ],
            [
                'judul' => 'Ketentuan DP dan Pelunasan',
                'kategori' => 'Kebijakan pembayaran & pengiriman',
                'isi' => 'Pembayaran di Crazyfans dilakukan bertahap yaitu DP dan pelunasan. Besaran DP minimal [ISI OLEH PEMILIK]. Proses sablon baru dapat dimulai setelah pembayaran DP tercatat oleh admin. Pelunasan dicatat sebelum pesanan diambil atau dikirim. Sisa tagihan dapat dipantau langsung melalui halaman Lacak Pesanan.',
            ],
            [
                'judul' => 'Standar Berkas Desain',
                'kategori' => 'Ketentuan desain',
                'isi' => 'Pada editor desain dan formulir pemesanan, unggahan gambar menerima berkas JPG dan PNG dengan ukuran maksimal 5 MB. Untuk hasil sablon maksimal dari berkas produksi eksternal, gunakan format vektor (CDR/AI/PDF) atau PNG resolusi tinggi tanpa latar belakang. Ketentuan resolusi detail: [ISI OLEH PEMILIK].',
            ],
            [
                'judul' => 'Estimasi Waktu Produksi dan Minimal Order',
                'kategori' => 'FAQ pemesanan',
                'isi' => 'Minimal order pemesanan kaos custom di Crazyfans adalah [ISI OLEH PEMILIK]. Estimasi waktu pengerjaan tergantung jumlah pesanan dan antrean produksi: [ISI OLEH PEMILIK]. Seluruh progres dari Menunggu, Desain, Sablon, Jahit, Finishing, hingga Selesai dapat dipantau dengan kode pesanan.',
            ],
            [
                'judul' => 'Pengambilan, Pengiriman, dan Lokasi Toko',
                'kategori' => 'Kebijakan pembayaran & pengiriman',
                'isi' => 'Workshop Crazyfans beralamat di Jl. Werkudoro, Slerok, Kec. Tegal Tim., Kota Tegal, Jawa Tengah 52192. Nomor WhatsApp resmi: 087728971928. Jam layanan: [ISI OLEH PEMILIK]. Pesanan dapat diambil langsung di workshop atau dikirim sesuai kesepakatan dengan admin.',
            ],
            [
                'judul' => 'Perbedaan Bahan 24s dan 30s',
                'kategori' => 'Daftar harga & bahan',
                'isi' => 'Cotton Combed 30s lebih tipis dan sejuk, cocok untuk iklim panas dan pemakaian kasual harian. Cotton Combed 24s sedikit lebih tebal sehingga tidak menerawang dan terasa lebih kokoh untuk seragam komunitas maupun merchandise.',
            ],
            [
                'judul' => 'Cara Cek Status Pesanan',
                'kategori' => 'Tanya jawab pilihan',
                'isi' => 'Masukkan kode pesanan Anda (format CF-0001) pada halaman Lacak Pesanan atau ketik kode pesanan tersebut langsung di widget asisten chatbot. Sistem akan menampilkan tahap produksi terkini, status pembayaran, dan sisa tagihan secara langsung.',
            ],
        ];

        foreach ($dokumenList as $dok) {
            DokumenPengetahuan::query()->updateOrCreate(
                ['judul' => $dok['judul']],
                [
                    'kategori' => $dok['kategori'],
                    'isi' => $dok['isi'],
                    'diperbarui' => now(),
                ]
            );
        }

        if (Pesanan::query()->count() === 0) {
            $contohPesanan = [
                [
                    'kode' => 'CF-0001',
                    'nama' => 'Budi Santoso',
                    'telp' => '081234567890',
                    'slug' => 'cotton-combed-24s',
                    'ukuran' => ['M' => 8, 'L' => 12, 'XL' => 4],
                    'sumber' => 'web',
                    'catatan' => 'Sablon depan logo komunitas, belakang daftar anggota (data contoh).',
                    'tahap' => 3,
                    'bayar' => [['jenis' => 'dp', 'jumlah' => 1140000, 'hari' => -3]],
                ],
                [
                    'kode' => 'CF-0002',
                    'nama' => 'Komunitas Vespa Tegal',
                    'telp' => '081398765432',
                    'slug' => 'cotton-combed-30s',
                    'ukuran' => ['M' => 10, 'L' => 20, 'XL' => 10, 'XXL' => 5],
                    'sumber' => 'whatsapp',
                    'catatan' => 'Warna hitam, sablon punggung A3 (data contoh).',
                    'tahap' => 5,
                    'bayar' => [
                        ['jenis' => 'dp', 'jumlah' => 2000000, 'hari' => -6],
                        ['jenis' => 'pelunasan', 'jumlah' => 1825000, 'hari' => -1],
                    ],
                ],
                [
                    'kode' => 'CF-0003',
                    'nama' => 'Siti Rahma',
                    'telp' => '085612341234',
                    'slug' => 'cotton-combed-24s',
                    'ukuran' => ['S' => 3, 'M' => 6, 'L' => 3],
                    'sumber' => 'web',
                    'catatan' => 'Menunggu konfirmasi ukuran XL/L (data contoh).',
                    'tahap' => 1,
                    'bayar' => [],
                ],
                [
                    'kode' => 'CF-0004',
                    'nama' => 'Karang Taruna Slerok',
                    'telp' => '087711223344',
                    'slug' => 'lengan-panjang-24s',
                    'ukuran' => ['M' => 5, 'L' => 10, 'XL' => 5],
                    'sumber' => 'whatsapp',
                    'catatan' => 'Untuk kegiatan panitia HUT (data contoh).',
                    'tahap' => 2,
                    'bayar' => [['jenis' => 'dp', 'jumlah' => 1000000, 'hari' => -2]],
                ],
                [
                    'kode' => 'CF-0005',
                    'nama' => 'Arif Hidayat',
                    'telp' => '082155667788',
                    'slug' => 'heavyweight-boxy-20s',
                    'ukuran' => ['L' => 6, 'XL' => 6],
                    'sumber' => 'web',
                    'catatan' => 'Batch pertama rilis lokal (data contoh).',
                    'tahap' => 6,
                    'bayar' => [
                        ['jenis' => 'dp', 'jumlah' => 750000, 'hari' => -10],
                        ['jenis' => 'pelunasan', 'jumlah' => 750000, 'hari' => -1],
                    ],
                ],
            ];

            foreach ($contohPesanan as $row) {
                $pelanggan = Pelanggan::query()->create([
                    'nama' => $row['nama'],
                    'nomor_telepon' => $row['telp'],
                ]);
                $produk = $produkModels[$row['slug']];
                $jumlah = array_sum($row['ukuran']);
                $totalTagihan = $jumlah * $produk->harga_dasar;
                $totalMasuk = array_sum(array_column($row['bayar'], 'jumlah'));
                $statusBayar = 'belum_bayar';
                if ($totalMasuk >= $totalTagihan) {
                    $statusBayar = 'lunas';
                } elseif ($totalMasuk > 0) {
                    $statusBayar = 'dp';
                }

                $pesanan = Pesanan::query()->create([
                    'kode_pesanan' => $row['kode'],
                    'id_pelanggan' => $pelanggan->id,
                    'id_produk' => $produk->id,
                    'jumlah' => $jumlah,
                    'ukuran' => $row['ukuran'],
                    'catatan' => $row['catatan'],
                    'sumber_pesanan' => $row['sumber'],
                    'total_tagihan' => $totalTagihan,
                    'status_pembayaran' => $statusBayar,
                    'id_tahapan_saat_ini' => $stages[$row['tahap']]->id,
                ]);

                foreach ($row['bayar'] as $b) {
                    Pembayaran::query()->create([
                        'id_pesanan' => $pesanan->id,
                        'jenis' => $b['jenis'],
                        'jumlah' => $b['jumlah'],
                        'tanggal' => now()->addDays($b['hari'])->toDateString(),
                        'catatan' => 'Pembayaran data contoh',
                    ]);
                }

                for ($u = 1; $u <= $row['tahap']; $u++) {
                    RiwayatTahapan::query()->create([
                        'id_pesanan' => $pesanan->id,
                        'id_tahapan' => $stages[$u]->id,
                        'catatan' => $u === 1 ? 'Pesanan masuk' : 'Diperbarui oleh admin',
                        'waktu' => now()->subDays($row['tahap'] - $u + 1),
                    ]);
                }
            }
        }

        if (LogChat::query()->count() === 0) {
            LogChat::query()->create([
                'pertanyaan' => 'Berapa harga kaos cotton combed 24s?',
                'jawaban' => 'Cotton Combed 24s mulai Rp 95.000/pcs (harga contoh, dikonfirmasi admin sesuai jumlah dan jenis sablon).',
                'skor' => 0.89,
                'dokumen_terpakai' => ['Daftar Harga & Bahan Kaos'],
                'dialihkan_ke_admin' => false,
                'waktu' => now()->subHours(5),
            ]);
            LogChat::query()->create([
                'pertanyaan' => 'Cek status pesanan CF-0001',
                'jawaban' => 'Status pesanan CF-0001: tahap Sablon. Pembayaran: DP (sisa tagihan Rp 1.140.000).',
                'skor' => 1.0,
                'dokumen_terpakai' => ['CF-0001'],
                'dialihkan_ke_admin' => false,
                'waktu' => now()->subHours(2),
            ]);
        }

        $this->call(LowonganKerjaSeeder::class);
    }
}
