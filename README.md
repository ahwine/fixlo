# Fixlo - Panduan Servis & Diagnosa Gadget

Fixlo adalah aplikasi web berbasis Laravel untuk membantu pengguna memahami kerusakan gadget (saat ini berfokus pada **handphone, tablet, dan laptop**, dengan struktur katalog yang siap dikembangkan ke kategori perangkat lain), mengikuti diagnosa interaktif, membaca panduan perbaikan langkah demi langkah ala iFixit, dan menemukan service center resmi terdekat.

## Fitur Utama

- **Katalog Perangkat & Skor Kemudahan Servis:** Jelajahi berdasarkan kategori, merek, nomor model, spesifikasi, masalah umum, dan rincian skor kemudahan perbaikan per komponen.
- **Diagnosa Kerusakan Terpandu:** Alur pertanyaan bertahap dengan pelacakan jawaban, tombol kembali/ulangi, dan evaluasi bobot deterministik menuju kemungkinan penyebab serta estimasi biaya.
- **Panduan Servis Mandiri:** Daftar perkakas dan suku cadang interaktif, persiapan awal, peringatan keselamatan, langkah bernomor dengan progres pengerjaan, serta bagian service center resmi di akhir panduan.
- **Peta Service Center Resmi & Authorized:** Filter merek/kota/jenis layanan, peta interaktif Leaflet + OpenStreetMap, deteksi lokasi browser dengan pengurutan jarak Haversine, serta metadata verifikasi.
- **Akun Pengguna & Panel Admin:** Simpan panduan favorit, catat riwayat diagnosa/servis, dan kelola seluruh master data beserta langkah panduan, perkakas, suku cadang, pertanyaan diagnosa, dan skor perangkat dari `/admin`.

## Persiapan & Instalasi (Kompatibel Windows & Linux)

### Prasyarat
- PHP `>= 8.3` dengan ekstensi `pdo_mysql`, `mysqli`, `mbstring`, `openssl`, `fileinfo` aktif di `php.ini`
- Composer
- Node.js & npm
- MySQL / MariaDB (misalnya XAMPP, Laragon, Laravel Herd, atau MySQL/MariaDB native)

### Mengatasi Error `could not find driver (Connection: mysql)`
Error ini muncul jika ekstensi `pdo_mysql` belum aktif di file `php.ini` PHP yang sedang menjalankan `php artisan`.

- **Di Windows (Laragon / XAMPP / PHP CLI):**
  1. Buka file `php.ini` (cek lokasinya lewat perintah `php --ini`).
  2. Hapus tanda titik koma (`;`) pada baris:
     ```ini
     extension=pdo_mysql
     extension=mysqli
     extension=fileinfo
     ```
  3. Pastikan layanan MySQL sudah berjalan di Laragon/XAMPP Control Panel.

- **Di Linux:**
  1. Cek lokasi `php.ini` dengan `php --ini` (misalnya `/etc/php/php.ini`).
  2. Aktifkan `extension=pdo_mysql` dan `extension=mysqli` di `php.ini` (misalnya hapus tanda `;` pada kedua baris tersebut), lalu jalankan `php artisan serve` seperti biasa.
  3. Jika belum mengubah `/etc/php/php.ini`, perlu diingat bahwa `php -d extension=pdo_mysql artisan serve` tidak meneruskan flag `-d` ke proses worker `php -S`. Jalankan server langsung dengan:
     ```bash
     php -d extension=pdo_mysql -S 127.0.0.1:8000 -t public
     ```
  4. Pastikan service MySQL/MariaDB berjalan (misalnya XAMPP `/opt/lampp/lampp startmysql` atau `systemctl start mariadb`).

### Langkah Setup Proyek

1. **Instal dependensi backend & frontend:**
   ```bash
   composer install
   npm install
   ```
2. **Siapkan `.env` dan application key:**
   ```bash
   php -r "file_exists('.env') || copy('.env.example', '.env');"
   php artisan key:generate
   ```
3. **Buat database MySQL bernama `fixlo`** dan sesuaikan kredensial di `.env` (`DB_CONNECTION=mysql`, `DB_DATABASE=fixlo`, `DB_USERNAME=root`, `DB_PASSWORD=`).
4. **Jalankan migrasi, seeder data gadget, dan build aset:**
   ```bash
   php artisan migrate --seed
   php artisan storage:link
   npm run build
   ```
5. **Jalankan server pengembangan:**
   - Terminal 1: `php artisan serve`
   - Terminal 2: `npm run dev`

> **Catatan gambar di Windows:** Selain `php artisan storage:link`, Fixlo juga menyediakan route `/media/{path}` sehingga gambar yang diunggah melalui Admin tetap tampil normal meskipun sistem Windows tidak mengizinkan pembuatan symlink.

### Akun Demo Default (dari Seeder)
- **Admin:** `admin@fixlo.test` / password: `password`
- **Pengguna Biasa:** `user@fixlo.test` / password: `password`
