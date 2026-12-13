<?php

namespace Database\Seeders;

use App\Models\LowonganKerja;
use Illuminate\Database\Seeder;

class LowonganKerjaSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'judul' => 'Sales Online',
                'slug' => 'sales-online',
                'departemen' => 'Penjualan & CS',
                'lokasi' => 'Check Location',
                'opsi_penempatan' => ['Kota Tegal - Workshop Utama', 'Kota Tegal - Cabang Pusat', 'Remote / Hybrid'],
                'deskripsi' => 'Melayani konsultasi dan pemesanan produk custom melalui WhatsApp, media sosial, dan marketplace.',
            ],
            [
                'judul' => 'Shopkeeper',
                'slug' => 'shopkeeper',
                'departemen' => 'Operasional Toko',
                'lokasi' => 'Kota Tegal - Workshop Utama',
                'opsi_penempatan' => ['Kota Tegal - Workshop Utama', 'Kota Tegal - Cabang Pusat'],
                'deskripsi' => 'Menyambut pelanggan di toko, membantu pemilihan bahan/ukuran, serta menjaga kerapian display produk.',
            ],
            [
                'judul' => 'Graphic Designer',
                'slug' => 'graphic-designer',
                'departemen' => 'Kreatif & Desain',
                'lokasi' => 'Kota Tegal - Workshop Utama',
                'opsi_penempatan' => ['Kota Tegal - Workshop Utama', 'Remote / Hybrid'],
                'deskripsi' => 'Membuat mockup kaos, layout sablon DTF/plastisol, serta kebutuhan konten visual promosi.',
            ],
            [
                'judul' => 'Operator Mesin Bordir',
                'slug' => 'operator-mesin-bordir',
                'departemen' => 'Produksi Bordir',
                'lokasi' => 'Kota Tegal - Workshop Utama',
                'opsi_penempatan' => ['Kota Tegal - Workshop Utama'],
                'deskripsi' => 'Mengoperasikan dan melakukan perawatan dasar mesin bordir komputer untuk kemeja PDH dan polo shirt.',
            ],
            [
                'judul' => 'Operator Printing / Sablon',
                'slug' => 'operator-printing-sablon',
                'departemen' => 'Produksi Sablon',
                'lokasi' => 'Kota Tegal - Workshop Utama',
                'opsi_penempatan' => ['Kota Tegal - Workshop Utama'],
                'deskripsi' => 'Mengerjakan proses cetak sablon DTF, DTG, PNC, serta pengecekan kualitas hasil press.',
            ],
            [
                'judul' => 'Operator Cutting & Sewing',
                'slug' => 'operator-cutting-sewing',
                'departemen' => 'Konveksi',
                'lokasi' => 'Kota Tegal - Workshop Utama',
                'opsi_penempatan' => ['Kota Tegal - Workshop Utama'],
                'deskripsi' => 'Bertanggung jawab atas pemotongan pola bahan dan penjahitan kaos, jaket, atau seragam custom.',
            ],
            [
                'judul' => 'Staff Quality Control & Packing',
                'slug' => 'staff-qc-packing',
                'departemen' => 'Quality Control',
                'lokasi' => 'Kota Tegal - Workshop Utama',
                'opsi_penempatan' => ['Kota Tegal - Workshop Utama'],
                'deskripsi' => 'Memastikan setiap pesanan rapi, sesuai desain, bebas cacat, dan siap dikirim kepada pelanggan.',
            ],
        ];

        foreach ($items as $item) {
            LowonganKerja::updateOrCreate(['slug' => $item['slug']], array_merge($item, ['aktif' => true]));
        }
    }
}
