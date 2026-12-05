# Sistem Manajemen Toko Sederhana

Aplikasi web berbasis Laravel untuk mengelola operasional toko sederhana, mencakup manajemen kategori, stok produk, data pelanggan, serta pencatatan transaksi pesanan secara terintegrasi.

## Identitas Pengembang
* **Nama:** Agasetyo Denikaiyo
* **NIM:** 10124108
* **Kelas:** IF-3

## Teknologi yang Digunakan
* **Backend:** PHP 8.x, Laravel Framework
* **Frontend:** Blade Template Engine, Bootstrap 5.3, Bootstrap Icons
* **Database:** MySQL (Eloquent ORM)
* **Server Lokal:** Laragon

## Fitur Utama
* **Autentikasi Pengguna:** Sistem Login dan Logout menggunakan Laravel Auth serta proteksi rute privat dengan middleware `auth` dan CSRF Protection.
* **Dashboard Ringkasan:** Menampilkan statistik jumlah kategori, produk, pelanggan, total pendapatan, serta riwayat 5 pesanan terbaru.
* **CRUD Kategori:** Mengelola pengelompokan jenis barang beserta jumlah produk di dalamnya.
* **CRUD Produk:** Mengelola data barang, harga, stok, dan relasi ke kategori.
* **CRUD Pelanggan:** Mengelola database pelanggan dengan validasi format dan keunikan email.
* **CRUD Pesanan:** Pencatatan transaksi yang menghitung total harga otomatis (`harga × jumlah`) serta mengurangi/mengembalikan stok produk secara otomatis saat pesanan dibuat, diubah, atau dihapus.

## Cara Menjalankan Aplikasi
1. Clone repository ini:
   ```bash
   git clone <URL_REPOSITORY_GITHUB_ANDA>
   cd toko-sederhana