/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19  Distrib 10.11.16-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: crazyfans
-- ------------------------------------------------------
-- Server version	10.11.16-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
INSERT INTO `cache` VALUES
('crazyfans-cache-5c785c036466adea360111aa28563bfd556b5fba','i:3;',1797156645),
('crazyfans-cache-5c785c036466adea360111aa28563bfd556b5fba:timer','i:1797156645;',1797156645);
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `clipart`
--

DROP TABLE IF EXISTS `clipart`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `clipart` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `berkas` varchar(255) NOT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `clipart`
--

LOCK TABLES `clipart` WRITE;
/*!40000 ALTER TABLE `clipart` DISABLE KEYS */;
INSERT INTO `clipart` VALUES
(1,'Bintang','assets/clipart/star.svg',1,'2026-12-13 02:38:58','2026-12-13 02:38:58'),
(2,'Petir','assets/clipart/bolt.svg',1,'2026-12-13 02:38:58','2026-12-13 02:38:58'),
(3,'Perisai','assets/clipart/shield.svg',1,'2026-12-13 02:38:58','2026-12-13 02:38:58'),
(4,'Mahkota','assets/clipart/crown.svg',1,'2026-12-13 02:38:58','2026-12-13 02:38:58'),
(5,'Lingkaran','assets/clipart/circle.svg',1,'2026-12-13 02:38:58','2026-12-13 02:38:58');
/*!40000 ALTER TABLE `clipart` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `desain`
--

DROP TABLE IF EXISTS `desain`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `desain` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `id_pesanan` bigint(20) unsigned DEFAULT NULL,
  `session_key` varchar(100) DEFAULT NULL,
  `tampak` varchar(20) NOT NULL,
  `warna_kaos` varchar(30) NOT NULL DEFAULT '#14161C',
  `data_json` longtext DEFAULT NULL,
  `berkas_pratinjau` varchar(255) DEFAULT NULL,
  `sumber` varchar(20) NOT NULL DEFAULT 'editor',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `desain_id_pesanan_foreign` (`id_pesanan`),
  KEY `desain_session_key_index` (`session_key`),
  CONSTRAINT `desain_id_pesanan_foreign` FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `desain`
--

LOCK TABLES `desain` WRITE;
/*!40000 ALTER TABLE `desain` DISABLE KEYS */;
/*!40000 ALTER TABLE `desain` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `dokumen_pengetahuan`
--

DROP TABLE IF EXISTS `dokumen_pengetahuan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `dokumen_pengetahuan` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `judul` varchar(255) NOT NULL,
  `kategori` varchar(100) NOT NULL,
  `isi` longtext NOT NULL,
  `diperbarui` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `dokumen_pengetahuan`
--

LOCK TABLES `dokumen_pengetahuan` WRITE;
/*!40000 ALTER TABLE `dokumen_pengetahuan` DISABLE KEYS */;
INSERT INTO `dokumen_pengetahuan` VALUES
(1,'Daftar Harga & Bahan Kaos','Daftar harga & bahan','Harga contoh (ubah dari admin setelah diverifikasi pemilik): Cotton Combed 30s mulai Rp 85.000/pcs (ringan, adem, 150 gsm). Cotton Combed 24s mulai Rp 95.000/pcs (tebal pas, tidak menerawang, 185 gsm). Heavyweight Boxy 20s mulai Rp 125.000/pcs (235 gsm). Kaos Lengan Panjang 24s mulai Rp 110.000/pcs. Harga final dikonfirmasi admin sesuai jumlah dan jenis sablon.','2026-12-13 03:16:53','2026-12-13 02:38:58','2026-12-13 03:16:53'),
(2,'Cara Memesan Kaos Custom','FAQ pemesanan','Pelanggan dapat memesan langsung lewat formulir web di halaman Pesan. Jika belum memiliki desain, gunakan Editor Desain untuk merancang sisi depan dan belakang kaos lalu lampirkan ke pesanan. Setelah formulir dikirim, sistem menyimpan pesanan dan mengeluarkan kode pesanan seperti CF-0001 untuk pelacakan. Pelanggan juga dapat mengirim konfirmasi melalui WhatsApp Crazyfans.','2026-12-13 03:16:53','2026-12-13 02:38:58','2026-12-13 03:16:53'),
(3,'Ketentuan DP dan Pelunasan','Kebijakan pembayaran & pengiriman','Pembayaran di Crazyfans dilakukan bertahap yaitu DP dan pelunasan. Besaran DP minimal [ISI OLEH PEMILIK]. Proses sablon baru dapat dimulai setelah pembayaran DP tercatat oleh admin. Pelunasan dicatat sebelum pesanan diambil atau dikirim. Sisa tagihan dapat dipantau langsung melalui halaman Lacak Pesanan.','2026-12-13 03:16:53','2026-12-13 02:38:58','2026-12-13 03:16:53'),
(4,'Standar Berkas Desain','Ketentuan desain','Pada editor desain dan formulir pemesanan, unggahan gambar menerima berkas JPG dan PNG dengan ukuran maksimal 5 MB. Untuk hasil sablon maksimal dari berkas produksi eksternal, gunakan format vektor (CDR/AI/PDF) atau PNG resolusi tinggi tanpa latar belakang. Ketentuan resolusi detail: [ISI OLEH PEMILIK].','2026-12-13 03:16:53','2026-12-13 02:38:58','2026-12-13 03:16:53'),
(5,'Estimasi Waktu Produksi dan Minimal Order','FAQ pemesanan','Minimal order pemesanan kaos custom di Crazyfans adalah [ISI OLEH PEMILIK]. Estimasi waktu pengerjaan tergantung jumlah pesanan dan antrean produksi: [ISI OLEH PEMILIK]. Seluruh progres dari Menunggu, Desain, Sablon, Jahit, Finishing, hingga Selesai dapat dipantau dengan kode pesanan.','2026-12-13 03:16:53','2026-12-13 02:38:58','2026-12-13 03:16:53'),
(6,'Pengambilan, Pengiriman, dan Lokasi Toko','Kebijakan pembayaran & pengiriman','Workshop Crazyfans beralamat di Jl. Werkudoro, Slerok, Kec. Tegal Tim., Kota Tegal, Jawa Tengah 52192. Nomor WhatsApp resmi: 087728971928. Jam layanan: [ISI OLEH PEMILIK]. Pesanan dapat diambil langsung di workshop atau dikirim sesuai kesepakatan dengan admin.','2026-12-13 03:16:53','2026-12-13 02:38:58','2026-12-13 03:16:53'),
(7,'Perbedaan Bahan 24s dan 30s','Daftar harga & bahan','Cotton Combed 30s lebih tipis dan sejuk, cocok untuk iklim panas dan pemakaian kasual harian. Cotton Combed 24s sedikit lebih tebal sehingga tidak menerawang dan terasa lebih kokoh untuk seragam komunitas maupun merchandise.','2026-12-13 03:16:53','2026-12-13 02:38:58','2026-12-13 03:16:53'),
(8,'Cara Cek Status Pesanan','Tanya jawab pilihan','Masukkan kode pesanan Anda (format CF-0001) pada halaman Lacak Pesanan atau ketik kode pesanan tersebut langsung di widget asisten chatbot. Sistem akan menampilkan tahap produksi terkini, status pembayaran, dan sisa tagihan secara langsung.','2026-12-13 03:16:53','2026-12-13 02:38:58','2026-12-13 03:16:53');
/*!40000 ALTER TABLE `dokumen_pengetahuan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` varchar(255) NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` smallint(5) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `log_chat`
--

DROP TABLE IF EXISTS `log_chat`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `log_chat` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `pertanyaan` text NOT NULL,
  `jawaban` longtext NOT NULL,
  `skor` decimal(6,4) DEFAULT NULL,
  `dokumen_terpakai` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`dokumen_terpakai`)),
  `dialihkan_ke_admin` tinyint(1) NOT NULL DEFAULT 0,
  `waktu` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `log_chat`
--

LOCK TABLES `log_chat` WRITE;
/*!40000 ALTER TABLE `log_chat` DISABLE KEYS */;
INSERT INTO `log_chat` VALUES
(1,'Berapa harga kaos cotton combed 24s?','Cotton Combed 24s mulai Rp 95.000/pcs (harga contoh, dikonfirmasi admin sesuai jumlah dan jenis sablon).',0.8900,'[\"Daftar Harga & Bahan Kaos\"]',0,'2026-12-12 21:38:58','2026-12-13 02:38:58','2026-12-13 02:38:58'),
(2,'Cek status pesanan CF-0001','Status pesanan CF-0001: tahap Sablon. Pembayaran: DP (sisa tagihan Rp 1.140.000).',1.0000,'[\"CF-0001\"]',0,'2026-12-13 00:38:58','2026-12-13 02:38:58','2026-12-13 02:38:58'),
(3,'Berapa daftar harga kaos?','Maaf, informasi itu belum tersedia. Silakan hubungi admin kami di WhatsApp 087728971928.',0.0000,'[]',1,'2026-12-13 03:09:45','2026-12-13 03:09:45','2026-12-13 03:09:45'),
(4,'Apa perbedaan bahan 24s dan 30s?','Maaf, informasi itu belum tersedia. Silakan hubungi admin kami di WhatsApp 087728971928.',0.0000,'[]',1,'2026-12-13 03:09:48','2026-12-13 03:09:48','2026-12-13 03:09:48');
/*!40000 ALTER TABLE `log_chat` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES
(1,'0001_01_01_000000_create_users_table',1),
(2,'0001_01_01_000001_create_cache_table',1),
(3,'0001_01_01_000002_create_jobs_table',1),
(4,'2026_01_01_000001_create_crazyfans_tables',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pelanggan`
--

DROP TABLE IF EXISTS `pelanggan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pelanggan` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `nomor_telepon` varchar(30) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pelanggan`
--

LOCK TABLES `pelanggan` WRITE;
/*!40000 ALTER TABLE `pelanggan` DISABLE KEYS */;
INSERT INTO `pelanggan` VALUES
(1,'Budi Santoso','081234567890','2026-12-13 02:38:58','2026-12-13 02:38:58'),
(2,'Komunitas Vespa Tegal','081398765432','2026-12-13 02:38:58','2026-12-13 02:38:58'),
(3,'Siti Rahma','085612341234','2026-12-13 02:38:58','2026-12-13 02:38:58'),
(4,'Karang Taruna Slerok','087711223344','2026-12-13 02:38:58','2026-12-13 02:38:58'),
(5,'Arif Hidayat','082155667788','2026-12-13 02:38:58','2026-12-13 02:38:58');
/*!40000 ALTER TABLE `pelanggan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pembayaran`
--

DROP TABLE IF EXISTS `pembayaran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pembayaran` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `id_pesanan` bigint(20) unsigned NOT NULL,
  `jenis` varchar(20) NOT NULL,
  `jumlah` bigint(20) unsigned NOT NULL,
  `tanggal` date NOT NULL,
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `pembayaran_id_pesanan_foreign` (`id_pesanan`),
  CONSTRAINT `pembayaran_id_pesanan_foreign` FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pembayaran`
--

LOCK TABLES `pembayaran` WRITE;
/*!40000 ALTER TABLE `pembayaran` DISABLE KEYS */;
INSERT INTO `pembayaran` VALUES
(1,1,'dp',1140000,'2026-12-10','Pembayaran data contoh','2026-12-13 02:38:58','2026-12-13 02:38:58'),
(2,2,'dp',2000000,'2026-12-07','Pembayaran data contoh','2026-12-13 02:38:58','2026-12-13 02:38:58'),
(3,2,'pelunasan',1825000,'2026-12-12','Pembayaran data contoh','2026-12-13 02:38:58','2026-12-13 02:38:58'),
(4,4,'dp',1000000,'2026-12-11','Pembayaran data contoh','2026-12-13 02:38:58','2026-12-13 02:38:58'),
(5,5,'dp',750000,'2026-12-03','Pembayaran data contoh','2026-12-13 02:38:58','2026-12-13 02:38:58'),
(6,5,'pelunasan',750000,'2026-12-12','Pembayaran data contoh','2026-12-13 02:38:58','2026-12-13 02:38:58');
/*!40000 ALTER TABLE `pembayaran` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pengaturan`
--

DROP TABLE IF EXISTS `pengaturan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pengaturan` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `kunci` varchar(80) NOT NULL,
  `nilai` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pengaturan_kunci_unique` (`kunci`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pengaturan`
--

LOCK TABLES `pengaturan` WRITE;
/*!40000 ALTER TABLE `pengaturan` DISABLE KEYS */;
INSERT INTO `pengaturan` VALUES
(1,'alamat','Jl. Werkudoro, Slerok, Kec. Tegal Tim., Kota Tegal, Jawa Tengah 52192','2026-12-13 02:38:58','2026-12-13 02:38:58'),
(2,'whatsapp','087728971928','2026-12-13 02:38:58','2026-12-13 02:38:58'),
(3,'whatsapp_link','https://wa.me/6287728971928','2026-12-13 02:38:58','2026-12-13 02:38:58'),
(4,'jam_layanan','[ISI OLEH PEMILIK]','2026-12-13 02:38:58','2026-12-13 02:38:58');
/*!40000 ALTER TABLE `pengaturan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pengguna`
--

DROP TABLE IF EXISTS `pengguna`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pengguna` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `kata_sandi` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pengguna_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pengguna`
--

LOCK TABLES `pengguna` WRITE;
/*!40000 ALTER TABLE `pengguna` DISABLE KEYS */;
INSERT INTO `pengguna` VALUES
(1,'Admin Crazyfans','admin@crazyfans.id','$2y$12$lDSqe0MOgHQhfHGKid3M4uZMh94nyl2LXNMntRX92E28lT2F8tagq',NULL,'2026-12-13 02:38:58','2026-12-13 03:16:53');
/*!40000 ALTER TABLE `pengguna` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pesanan`
--

DROP TABLE IF EXISTS `pesanan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pesanan` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `kode_pesanan` varchar(20) NOT NULL,
  `id_pelanggan` bigint(20) unsigned NOT NULL,
  `id_produk` bigint(20) unsigned NOT NULL,
  `jumlah` int(10) unsigned NOT NULL,
  `ukuran` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`ukuran`)),
  `catatan` text DEFAULT NULL,
  `sumber_pesanan` varchar(20) NOT NULL DEFAULT 'web',
  `total_tagihan` bigint(20) unsigned NOT NULL,
  `status_pembayaran` varchar(20) NOT NULL DEFAULT 'belum_bayar',
  `id_tahapan_saat_ini` bigint(20) unsigned DEFAULT NULL,
  `dibatalkan_pada` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pesanan_kode_pesanan_unique` (`kode_pesanan`),
  KEY `pesanan_id_pelanggan_foreign` (`id_pelanggan`),
  KEY `pesanan_id_produk_foreign` (`id_produk`),
  KEY `pesanan_id_tahapan_saat_ini_foreign` (`id_tahapan_saat_ini`),
  CONSTRAINT `pesanan_id_pelanggan_foreign` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `pesanan_id_produk_foreign` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `pesanan_id_tahapan_saat_ini_foreign` FOREIGN KEY (`id_tahapan_saat_ini`) REFERENCES `tahapan_produksi` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pesanan`
--

LOCK TABLES `pesanan` WRITE;
/*!40000 ALTER TABLE `pesanan` DISABLE KEYS */;
INSERT INTO `pesanan` VALUES
(1,'CF-0001',1,1,24,'{\"M\":8,\"L\":12,\"XL\":4}','Sablon depan logo komunitas, belakang daftar anggota (data contoh).','web',2280000,'dp',3,NULL,'2026-12-13 02:38:58','2026-12-13 02:38:58'),
(2,'CF-0002',2,2,45,'{\"M\":10,\"L\":20,\"XL\":10,\"XXL\":5}','Warna hitam, sablon punggung A3 (data contoh).','whatsapp',3825000,'lunas',5,NULL,'2026-12-13 02:38:58','2026-12-13 02:38:58'),
(3,'CF-0003',3,1,12,'{\"S\":3,\"M\":6,\"L\":3}','Menunggu konfirmasi ukuran XL/L (data contoh).','web',1140000,'belum_bayar',1,NULL,'2026-12-13 02:38:58','2026-12-13 02:38:58'),
(4,'CF-0004',4,4,20,'{\"M\":5,\"L\":10,\"XL\":5}','Untuk kegiatan panitia HUT (data contoh).','whatsapp',2200000,'dp',2,NULL,'2026-12-13 02:38:58','2026-12-13 02:38:58'),
(5,'CF-0005',5,3,12,'{\"L\":6,\"XL\":6}','Batch pertama rilis lokal (data contoh).','web',1500000,'lunas',6,NULL,'2026-12-13 02:38:58','2026-12-13 02:38:58');
/*!40000 ALTER TABLE `pesanan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `produk`
--

DROP TABLE IF EXISTS `produk`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `produk` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama_produk` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `kategori` varchar(80) NOT NULL DEFAULT 'Kaos',
  `bahan` varchar(255) NOT NULL,
  `gsm` smallint(5) unsigned DEFAULT NULL,
  `deskripsi_singkat` text DEFAULT NULL,
  `harga_dasar` bigint(20) unsigned NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `warna_tersedia` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`warna_tersedia`)),
  `ukuran_tersedia` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`ukuran_tersedia`)),
  `badge` varchar(50) DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `produk_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `produk`
--

LOCK TABLES `produk` WRITE;
/*!40000 ALTER TABLE `produk` DISABLE KEYS */;
INSERT INTO `produk` VALUES
(1,'Cotton Combed 24s','cotton-combed-24s','Kaos','100% Cotton Combed 24s',185,'Tebal pas dan tidak menerawang, cocok untuk sablon plastisol maupun DTF.',95000,NULL,'[{\"nama\":\"Hitam\",\"hex\":\"#14161C\"},{\"nama\":\"Putih\",\"hex\":\"#F7F7F5\"},{\"nama\":\"Merah Maroon\",\"hex\":\"#7A1C24\"},{\"nama\":\"Navy\",\"hex\":\"#1E2A44\"},{\"nama\":\"Abu Misty\",\"hex\":\"#9CA3AF\"},{\"nama\":\"Krem\",\"hex\":\"#E8DFD1\"}]','[\"S\",\"M\",\"L\",\"XL\",\"XXL\",\"3XL\"]','Terlaris',1,'2026-12-13 02:38:58','2026-12-13 02:38:58'),
(2,'Cotton Combed 30s','cotton-combed-30s','Kaos','100% Cotton Combed 30s',150,'Ringan dan sejuk dipakai harian, nyaman untuk acara komunitas dan distro.',85000,NULL,'[{\"nama\":\"Hitam\",\"hex\":\"#14161C\"},{\"nama\":\"Putih\",\"hex\":\"#F7F7F5\"},{\"nama\":\"Merah Maroon\",\"hex\":\"#7A1C24\"},{\"nama\":\"Navy\",\"hex\":\"#1E2A44\"},{\"nama\":\"Abu Misty\",\"hex\":\"#9CA3AF\"},{\"nama\":\"Krem\",\"hex\":\"#E8DFD1\"}]','[\"S\",\"M\",\"L\",\"XL\",\"XXL\",\"3XL\"]','Adem & Ringan',1,'2026-12-13 02:38:58','2026-12-13 02:38:58'),
(3,'Heavyweight Boxy 20s','heavyweight-boxy-20s','Oversize','100% Cotton Heavyweight 20s',235,'Potongan boxy streetwear dengan rib leher tebal dan jatuh yang tegas.',125000,NULL,'[{\"nama\":\"Hitam\",\"hex\":\"#14161C\"},{\"nama\":\"Putih\",\"hex\":\"#F7F7F5\"},{\"nama\":\"Merah Maroon\",\"hex\":\"#7A1C24\"},{\"nama\":\"Navy\",\"hex\":\"#1E2A44\"},{\"nama\":\"Abu Misty\",\"hex\":\"#9CA3AF\"},{\"nama\":\"Krem\",\"hex\":\"#E8DFD1\"}]','[\"M\",\"L\",\"XL\",\"XXL\"]','Baru',1,'2026-12-13 02:38:58','2026-12-13 02:38:58'),
(4,'Kaos Lengan Panjang 24s','lengan-panjang-24s','Lengan Panjang','100% Cotton Combed 24s',185,'Nyaman untuk kegiatan luar ruang maupun seragam komunitas.',110000,NULL,'[{\"nama\":\"Hitam\",\"hex\":\"#14161C\"},{\"nama\":\"Putih\",\"hex\":\"#F7F7F5\"},{\"nama\":\"Merah Maroon\",\"hex\":\"#7A1C24\"},{\"nama\":\"Navy\",\"hex\":\"#1E2A44\"},{\"nama\":\"Abu Misty\",\"hex\":\"#9CA3AF\"},{\"nama\":\"Krem\",\"hex\":\"#E8DFD1\"}]','[\"S\",\"M\",\"L\",\"XL\",\"XXL\",\"3XL\"]',NULL,1,'2026-12-13 02:38:58','2026-12-13 02:38:58'),
(5,'Jaket Hoodie Fleece','jaket-hoodie-fleece','Jaket','Cotton Fleece Premium',280,'Hoodie tebal dan lembut dengan kantong kanguru, cocok untuk sablon maupun bordir.',185000,NULL,'[{\"nama\":\"Hitam\",\"hex\":\"#14161C\"},{\"nama\":\"Putih\",\"hex\":\"#F7F7F5\"},{\"nama\":\"Merah Maroon\",\"hex\":\"#7A1C24\"},{\"nama\":\"Navy\",\"hex\":\"#1E2A44\"},{\"nama\":\"Abu Misty\",\"hex\":\"#9CA3AF\"},{\"nama\":\"Krem\",\"hex\":\"#E8DFD1\"}]','[\"M\",\"L\",\"XL\",\"XXL\",\"3XL\"]','Terlaris',1,'2026-12-13 03:16:53','2026-12-13 03:16:53'),
(6,'Jaket Coach Windbreaker','jaket-coach-windbreaker','Jaket','Taslan / Parasut Premium',160,'Jaket kerah kancing snap tahan angin, pas untuk komunitas motor, band, dan event.',195000,NULL,'[{\"nama\":\"Hitam\",\"hex\":\"#14161C\"},{\"nama\":\"Putih\",\"hex\":\"#F7F7F5\"},{\"nama\":\"Merah Maroon\",\"hex\":\"#7A1C24\"},{\"nama\":\"Navy\",\"hex\":\"#1E2A44\"},{\"nama\":\"Abu Misty\",\"hex\":\"#9CA3AF\"},{\"nama\":\"Krem\",\"hex\":\"#E8DFD1\"}]','[\"M\",\"L\",\"XL\",\"XXL\"]','Jaket Band',1,'2026-12-13 03:16:53','2026-12-13 03:16:53'),
(7,'Kemeja PDH Bordir','kemeja-pdh-bordir','Kemeja Bordir','American / Japan Drill',210,'Kemeja seragam kerja atau organisasi lengkap dengan dua saku dada dan bordir komputer.',145000,NULL,'[{\"nama\":\"Hitam\",\"hex\":\"#14161C\"},{\"nama\":\"Putih\",\"hex\":\"#F7F7F5\"},{\"nama\":\"Merah Maroon\",\"hex\":\"#7A1C24\"},{\"nama\":\"Navy\",\"hex\":\"#1E2A44\"},{\"nama\":\"Abu Misty\",\"hex\":\"#9CA3AF\"},{\"nama\":\"Krem\",\"hex\":\"#E8DFD1\"}]','[\"S\",\"M\",\"L\",\"XL\",\"XXL\",\"3XL\"]','Bordir',1,'2026-12-13 03:16:53','2026-12-13 03:16:53'),
(8,'Polo Shirt Lacoste Bordir','polo-shirt-bordir','Polo Bordir','Cotton Pique / Lacoste CVC',220,'Kaos berkerah rapi untuk seragam kantor, panitia, maupun komunitas dengan bordir dada.',115000,NULL,'[{\"nama\":\"Hitam\",\"hex\":\"#14161C\"},{\"nama\":\"Putih\",\"hex\":\"#F7F7F5\"},{\"nama\":\"Merah Maroon\",\"hex\":\"#7A1C24\"},{\"nama\":\"Navy\",\"hex\":\"#1E2A44\"},{\"nama\":\"Abu Misty\",\"hex\":\"#9CA3AF\"},{\"nama\":\"Krem\",\"hex\":\"#E8DFD1\"}]','[\"S\",\"M\",\"L\",\"XL\",\"XXL\",\"3XL\"]','Bordir',1,'2026-12-13 03:16:53','2026-12-13 03:16:53'),
(9,'Bendera Kain Custom','bendera-kain-custom','Bendera','Satin / TC / Polyester',110,'Cetak bendera komunitas, suporter, atau event dengan jahit neci keliling dan warna tajam.',75000,NULL,'[{\"nama\":\"Hitam\",\"hex\":\"#14161C\"},{\"nama\":\"Putih\",\"hex\":\"#F7F7F5\"},{\"nama\":\"Merah Maroon\",\"hex\":\"#7A1C24\"},{\"nama\":\"Navy\",\"hex\":\"#1E2A44\"},{\"nama\":\"Abu Misty\",\"hex\":\"#9CA3AF\"},{\"nama\":\"Krem\",\"hex\":\"#E8DFD1\"}]','[\"60x90\",\"90x120\",\"120x180\",\"150x225\"]','Custom',1,'2026-12-13 03:16:53','2026-12-13 03:16:53'),
(10,'Totebag Kanvas Custom','totebag-kanvas-custom','Aksesori','Kanvas Tebal Natural',260,'Totebag kuat untuk merchandise seminar, event kampus, maupun kebutuhan harian.',45000,NULL,'[{\"nama\":\"Hitam\",\"hex\":\"#14161C\"},{\"nama\":\"Putih\",\"hex\":\"#F7F7F5\"},{\"nama\":\"Merah Maroon\",\"hex\":\"#7A1C24\"},{\"nama\":\"Navy\",\"hex\":\"#1E2A44\"},{\"nama\":\"Abu Misty\",\"hex\":\"#9CA3AF\"},{\"nama\":\"Krem\",\"hex\":\"#E8DFD1\"}]','[\"30x40\",\"35x42\"]',NULL,1,'2026-12-13 03:16:53','2026-12-13 03:16:53');
/*!40000 ALTER TABLE `produk` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `riwayat_tahapan`
--

DROP TABLE IF EXISTS `riwayat_tahapan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `riwayat_tahapan` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `id_pesanan` bigint(20) unsigned NOT NULL,
  `id_tahapan` bigint(20) unsigned NOT NULL,
  `catatan` text DEFAULT NULL,
  `waktu` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `riwayat_tahapan_id_pesanan_foreign` (`id_pesanan`),
  KEY `riwayat_tahapan_id_tahapan_foreign` (`id_tahapan`),
  CONSTRAINT `riwayat_tahapan_id_pesanan_foreign` FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `riwayat_tahapan_id_tahapan_foreign` FOREIGN KEY (`id_tahapan`) REFERENCES `tahapan_produksi` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `riwayat_tahapan`
--

LOCK TABLES `riwayat_tahapan` WRITE;
/*!40000 ALTER TABLE `riwayat_tahapan` DISABLE KEYS */;
INSERT INTO `riwayat_tahapan` VALUES
(1,1,1,'Pesanan masuk','2026-12-10 02:38:58'),
(2,1,2,'Diperbarui oleh admin','2026-12-11 02:38:58'),
(3,1,3,'Diperbarui oleh admin','2026-12-12 02:38:58'),
(4,2,1,'Pesanan masuk','2026-12-08 02:38:58'),
(5,2,2,'Diperbarui oleh admin','2026-12-09 02:38:58'),
(6,2,3,'Diperbarui oleh admin','2026-12-10 02:38:58'),
(7,2,4,'Diperbarui oleh admin','2026-12-11 02:38:58'),
(8,2,5,'Diperbarui oleh admin','2026-12-12 02:38:58'),
(9,3,1,'Pesanan masuk','2026-12-12 02:38:58'),
(10,4,1,'Pesanan masuk','2026-12-11 02:38:58'),
(11,4,2,'Diperbarui oleh admin','2026-12-12 02:38:58'),
(12,5,1,'Pesanan masuk','2026-12-07 02:38:58'),
(13,5,2,'Diperbarui oleh admin','2026-12-08 02:38:58'),
(14,5,3,'Diperbarui oleh admin','2026-12-09 02:38:58'),
(15,5,4,'Diperbarui oleh admin','2026-12-10 02:38:58'),
(16,5,5,'Diperbarui oleh admin','2026-12-11 02:38:58'),
(17,5,6,'Diperbarui oleh admin','2026-12-12 02:38:58');
/*!40000 ALTER TABLE `riwayat_tahapan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES
('lB7oN3sbWo97RJsYWOlJ2JA2h6V8DgHyrCSVrGKG',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJHME0xbVdCSzljTEE1UnZwUGtFYVBOZlNHZWJrenl5UHo5aURzWkN4IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9wZXNhbiIsInJvdXRlIjoicGVzYW4uY3JlYXRlIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwiZGVzYWluX3Nlc3Npb25fa2V5IjoiMjA3MmM2YTgtOTlkYy00MjA3LWFkMDgtOTlmOTg5NWM3YzBlIn0=',1797156978);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tahapan_produksi`
--

DROP TABLE IF EXISTS `tahapan_produksi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `tahapan_produksi` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama_tahapan` varchar(80) NOT NULL,
  `urutan` smallint(5) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tahapan_produksi_urutan_unique` (`urutan`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tahapan_produksi`
--

LOCK TABLES `tahapan_produksi` WRITE;
/*!40000 ALTER TABLE `tahapan_produksi` DISABLE KEYS */;
INSERT INTO `tahapan_produksi` VALUES
(1,'Menunggu',1,'2026-12-13 02:38:58','2026-12-13 02:38:58'),
(2,'Desain',2,'2026-12-13 02:38:58','2026-12-13 02:38:58'),
(3,'Sablon',3,'2026-12-13 02:38:58','2026-12-13 02:38:58'),
(4,'Jahit',4,'2026-12-13 02:38:58','2026-12-13 02:38:58'),
(5,'Finishing',5,'2026-12-13 02:38:58','2026-12-13 02:38:58'),
(6,'Selesai',6,'2026-12-13 02:38:58','2026-12-13 02:38:58');
/*!40000 ALTER TABLE `tahapan_produksi` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'crazyfans'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-13 17:18:10
