# Crazyfans

Platform manajemen pemesanan, editor desain kaos berbasis browser (Fabric.js), pelacakan 6 tahap produksi, dan integrasi chatbot FAQ berbasis RAG (Python Flask + FAISS) untuk UMKM Crazyfans Kota Tegal.

## Prasyarat (Windows + XAMPP)
- XAMPP dengan Apache & MySQL/MariaDB aktif (PHP >= 8.3, direkomendasikan mengaktifkan `extension=zip` dan `extension=gd` di `C:\xampp\php\php.ini`)
- Composer
- Node.js & npm
- Python 3.10+ (untuk layanan chatbot RAG)

## Konfigurasi Database XAMPP
1. Nyalakan **Apache** dan **MySQL** di XAMPP Control Panel.
2. Buka `http://localhost/phpmyadmin` lalu buat database bernama `crazyfans` (charset `utf8mb4_unicode_ci`), atau impor file dump `database/crazyfans.sql`.
3. Salin `.env.example` menjadi `.env` jika belum ada, pastikan koneksi database berikut:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=crazyfans
   DB_USERNAME=root
   DB_PASSWORD=
   ```

## Instalasi & Menjalankan Aplikasi Laravel
```powershell
composer install
npm install
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```
Akses situs publik di `http://127.0.0.1:8000` dan panel admin di `http://127.0.0.1:8000/admin/login`.

Akun admin awal diambil dari `.env`:
- `ADMIN_EMAIL` (default `admin@crazyfans.id`)
- `ADMIN_PASSWORD` (default `admin12345` — **wajib diganti** sebelum dipakai produksi)

> **Catatan data contoh:** Harga produk, pesanan `CF-0001` s.d. `CF-0005`, dan beberapa isi dokumen FAQ di seeder adalah **data contoh**. Pemilik perlu mengganti nilai bertanda `[ISI OLEH PEMILIK]` melalui menu **Pengaturan** dan **Basis Pengetahuan** di panel admin.

## Menjalankan Layanan RAG Chatbot (Python Flask)
```powershell
cd rag-service
python -m venv .venv
.\.venv\Scripts\Activate.ps1
pip install -r requirements.txt
copy .env.example .env
python app.py
```
Isi `LLM_API_KEY` dan samakan `RAG_INTERNAL_TOKEN` dengan `.env` Laravel. Setelah layanan berjalan di `http://127.0.0.1:5001`, buka panel admin menu **Basis Pengetahuan** lalu klik **Perbarui Indeks**.

## Backup Database (XAMPP)
```powershell
C:\xampp\mysql\bin\mysqldump.exe -u root crazyfans > database\crazyfans.sql
```

## Menjalankan Pengujian Otomatis
```powershell
php artisan test
```
