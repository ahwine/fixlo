# Laporan Uji Kompetensi Keahlian (UKK) - Fixlo

## 1. Project Overview
Fixlo adalah aplikasi web komprehensif yang dirancang untuk membantu pengguna melakukan troubleshooting pada perangkat elektronik, menemukan panduan perbaikan mandiri, serta mencari lokasi service center terdekat.

## 2. Problem Statement
Banyak pengguna perangkat elektronik merasa kesulitan ketika perangkatnya mengalami kerusakan. Mereka sering kali bingung apakah kerusakan tersebut bisa diperbaiki sendiri atau harus dibawa ke tempat servis, serta kurangnya akses ke panduan perbaikan yang jelas dan terpercaya.

## 3. Objectives
- Menyediakan sistem troubleshooting interaktif.
- Menyediakan panduan perbaikan (repair guides) langkah demi langkah.
- Menyediakan direktori lokasi service center resmi dan terpercaya.

## 4. Use-case Diagram
Aktor: Guest, User (Terdaftar), Admin.
- Guest: Mencari perangkat, melihat panduan, mencari service center.
- User: Semua hak Guest + menyimpan panduan favorit, melihat riwayat troubleshooting.
- Admin: Mengelola master data (kategori, brand, perangkat, masalah, panduan, service center).

## 5. ERD & Database
Sistem menggunakan MySQL relational database. Tabel utama meliputi:
- `users`
- `device_categories`, `brands`, `devices`, `problems`
- `troubleshooting_flows`, `questions`, `options`, `results`
- `repair_guides`, `guide_steps`, `tools`, `parts`
- `service_centers`

## 6. Testing & Debugging
Pengujian dilakukan menggunakan fitur bawaan Laravel (Pest/PHPUnit). Kendala utama yang ditemukan adalah pengelolaan environment database (SQLite vs MySQL), yang diselesaikan dengan menyesuaikan `.env` dan memastikan ekstensi PHP PDO sesuai.

## 7. Installation Guide
1. `git clone <repo>`
2. `composer install`
3. `npm install && npm run build`
4. Sesuaikan file `.env` dengan kredensial database (MySQL).
5. `php artisan key:generate`
6. `php artisan migrate:fresh --seed`
7. `php artisan serve`
