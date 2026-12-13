<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengguna', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('email')->unique();
            $table->string('kata_sandi');
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('pelanggan', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('nomor_telepon', 30);
            $table->timestamps();
        });

        Schema::create('produk', function (Blueprint $table) {
            $table->id();
            $table->string('nama_produk');
            $table->string('slug')->unique();
            $table->string('kategori', 80)->default('Kaos');
            $table->string('bahan');
            $table->unsignedSmallInteger('gsm')->nullable();
            $table->text('deskripsi_singkat')->nullable();
            $table->unsignedBigInteger('harga_dasar');
            $table->string('gambar')->nullable();
            $table->json('warna_tersedia');
            $table->json('ukuran_tersedia');
            $table->string('badge', 50)->nullable();
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        Schema::create('tahapan_produksi', function (Blueprint $table) {
            $table->id();
            $table->string('nama_tahapan', 80);
            $table->unsignedSmallInteger('urutan')->unique();
            $table->timestamps();
        });

        Schema::create('pesanan', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pesanan', 20)->unique();
            $table->foreignId('id_pelanggan')->constrained('pelanggan')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('id_produk')->constrained('produk')->cascadeOnUpdate()->restrictOnDelete();
            $table->unsignedInteger('jumlah');
            $table->json('ukuran');
            $table->text('catatan')->nullable();
            $table->string('sumber_pesanan', 20)->default('web');
            $table->unsignedBigInteger('total_tagihan');
            $table->string('status_pembayaran', 20)->default('belum_bayar');
            $table->foreignId('id_tahapan_saat_ini')->nullable()->constrained('tahapan_produksi')->cascadeOnUpdate()->nullOnDelete();
            $table->timestamp('dibatalkan_pada')->nullable();
            $table->timestamps();
        });

        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_pesanan')->constrained('pesanan')->cascadeOnUpdate()->cascadeOnDelete();
            $table->string('jenis', 20);
            $table->unsignedBigInteger('jumlah');
            $table->date('tanggal');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });

        Schema::create('desain', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_pesanan')->nullable()->constrained('pesanan')->cascadeOnUpdate()->cascadeOnDelete();
            $table->string('session_key', 100)->nullable()->index();
            $table->string('tampak', 20);
            $table->string('warna_kaos', 30)->default('#14161C');
            $table->longText('data_json')->nullable();
            $table->string('berkas_pratinjau')->nullable();
            $table->string('sumber', 20)->default('editor');
            $table->timestamps();
        });

        Schema::create('riwayat_tahapan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_pesanan')->constrained('pesanan')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('id_tahapan')->constrained('tahapan_produksi')->cascadeOnUpdate()->restrictOnDelete();
            $table->text('catatan')->nullable();
            $table->timestamp('waktu')->useCurrent();
        });

        Schema::create('dokumen_pengetahuan', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('kategori', 100);
            $table->longText('isi');
            $table->timestamp('diperbarui')->useCurrent();
            $table->timestamps();
        });

        Schema::create('log_chat', function (Blueprint $table) {
            $table->id();
            $table->text('pertanyaan');
            $table->longText('jawaban');
            $table->decimal('skor', 6, 4)->nullable();
            $table->json('dokumen_terpakai')->nullable();
            $table->boolean('dialihkan_ke_admin')->default(false);
            $table->timestamp('waktu')->useCurrent();
            $table->timestamps();
        });

        Schema::create('clipart', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100);
            $table->string('berkas');
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        Schema::create('pengaturan', function (Blueprint $table) {
            $table->id();
            $table->string('kunci', 80)->unique();
            $table->text('nilai')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaturan');
        Schema::dropIfExists('clipart');
        Schema::dropIfExists('log_chat');
        Schema::dropIfExists('dokumen_pengetahuan');
        Schema::dropIfExists('riwayat_tahapan');
        Schema::dropIfExists('desain');
        Schema::dropIfExists('pembayaran');
        Schema::dropIfExists('pesanan');
        Schema::dropIfExists('tahapan_produksi');
        Schema::dropIfExists('produk');
        Schema::dropIfExists('pelanggan');
        Schema::dropIfExists('pengguna');
    }
};
