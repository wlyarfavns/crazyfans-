<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lowongan_kerja', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('slug')->unique();
            $table->string('departemen', 100);
            $table->string('lokasi', 150);
            $table->json('opsi_penempatan')->nullable();
            $table->text('deskripsi')->nullable();
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        Schema::create('lamaran_kerja', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_lowongan')->constrained('lowongan_kerja')->cascadeOnUpdate()->cascadeOnDelete();
            $table->string('nama_lengkap');
            $table->string('jenis_kelamin', 20)->nullable();
            $table->string('tempat_lahir', 100)->nullable();
            $table->string('tahun_lahir', 10)->nullable();
            $table->text('alamat_lengkap')->nullable();
            $table->string('negara', 80)->default('Indonesia');
            $table->string('kab_kota', 120)->nullable();
            $table->string('kelurahan', 120)->nullable();
            $table->string('nomor_wa', 30);
            $table->json('skills')->nullable();
            $table->string('perusahaan_terakhir')->nullable();
            $table->string('posisi_terakhir')->nullable();
            $table->text('alasan_resign')->nullable();
            $table->unsignedBigInteger('gaji_terakhir')->default(0);
            $table->unsignedBigInteger('gaji_diharapkan')->default(0);
            $table->string('lokasi_penempatan', 150)->nullable();
            $table->string('berkas_cv')->nullable();
            $table->string('berkas_pendukung')->nullable();
            $table->string('status', 30)->default('baru');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lamaran_kerja');
        Schema::dropIfExists('lowongan_kerja');
    }
};
