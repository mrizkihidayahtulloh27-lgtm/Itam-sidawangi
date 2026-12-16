# ITAM SIDAWANGI

**Sistem Informasi Inventarisasi Aset dan Manajemen Barang Milik Daerah (BMD) RSUD Sidawangi**

## Deskripsi Project

ITAM Sidawangi merupakan aplikasi berbasis web yang dikembangkan menggunakan framework Laravel untuk membantu proses pengelolaan, pencatatan, pemantauan, dan pelaporan aset atau Barang Milik Daerah (BMD) di lingkungan RSUD Sidawangi.

Aplikasi ini dirancang untuk mempermudah pengelolaan inventarisasi aset berdasarkan hak akses masing-masing pengguna.

## Fitur Utama

- **Admin IT:** Mengelola data aset, ruangan, mutasi, pemeliharaan, laporan, dan pengaturan sistem.
- **Pengurus BMD:** Mengelola data master, pengadaan, pelabelan, dan laporan aset.
- **Staf Ruangan:** Melihat data aset ruangan, melakukan konfirmasi, dan melaporkan kondisi aset.
- **Direktur:** Melihat ringkasan, laporan, sebaran aset, dan ekspor data.

## Teknologi yang Digunakan

- Laravel
- PHP
- MySQL
- HTML
- CSS
- JavaScript
- Vite

## Persyaratan Sistem

- PHP sesuai versi yang dibutuhkan Laravel
- Composer
- Node.js dan NPM
- MySQL
- Laragon (opsional, untuk lingkungan pengembangan lokal)

## Instalasi

1. Clone repository:

   ```bash
   git clone https://github.com/mrizkihidayahtulloh27-lgtm/Itam-sidawangi.git
   ```

2. Masuk ke direktori project:

   ```bash
   cd Itam-sidawangi
   ```

3. Install dependency PHP:

   ```bash
   composer install
   ```

4. Salin file konfigurasi:

   ```bash
   cp .env.example .env
   ```

5. Generate application key:

   ```bash
   php artisan key:generate
   ```

6. Atur konfigurasi database pada file `.env`.

7. Jalankan migrasi database:

   ```bash
   php artisan migrate --seed
   ```

8. Install dependency frontend:

   ```bash
   npm install
   ```

9. Jalankan aplikasi:

   ```bash
   npm run dev
   ```

   Pada terminal lain:

   ```bash
   php artisan serve
   ```

10. Buka aplikasi melalui browser pada alamat:

   ```text
   http://127.0.0.1:8000
   ```

## Pengembang

Project ITAM Sidawangi dikembangkan untuk mendukung digitalisasi pengelolaan inventarisasi aset dan Barang Milik Daerah di lingkungan RSUD Sidawangi.