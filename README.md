# PickBahari

Aplikasi Laravel 12 dan Bootstrap 5 untuk memilih lauk warteg sesuai selera, pantangan, dan anggaran. Bootstrap dan foto menu tersedia secara lokal.

## Setup di Windows

Nyalakan MySQL di XAMPP. Kalau database `pickbahari` belum ada, jalankan isi `database/create_database.sql` di tab SQL phpMyAdmin. Konfigurasi bawaan memakai `127.0.0.1:3306`, user `root`, dan password kosong. Sesuaikan `.env` jika konfigurasi XAMPP kamu berbeda.

Jika `.env` belum ada, salin `.env.example` dan jalankan `php artisan key:generate`. Jika folder `vendor` atau `node_modules` belum ada, jalankan `composer install` atau `npm ci` sesuai kebutuhan.

```powershell
php artisan migrate --seed
```

Jalankan `npm run dev` di satu terminal, lalu `php artisan serve` di terminal lain. Buka http://127.0.0.1:8000.

## Katalog

Migration membuat tabel `foods`, dan `FoodSeeder` memasukkan 27 hidangan contoh. Untuk menambahkan kembali baris demo yang belum ada, jalankan `php artisan db:seed --class=FoodSeeder`. Seeder menjaga perubahan pada baris yang sudah ada.

Nama, harga, kategori, rasa, dan informasi gizi bisa dikelola di halaman admin `/admin/menu` (tambah, ubah, hapus). Pertahankan nilai `slug` untuk hidangan yang sudah ada agar foto, tautan menu, dan rujukan favorit atau pesanan tetap cocok. Foto menu ada di `public/images/menu/{slug}.jpg`, dengan kredit di `public/images/menu/CREDITS.md`.

Nilai gizi di halaman detail adalah data contoh per porsi. Pilihan selera, piring, favorit, dan riwayat memakai sesi yang disimpan di MySQL. Pesanan dan pembayaran masih berupa simulasi.

## Warteg mitra

Tabel `wartegs` berisi warteg contoh (fiktif) dari `WartegSeeder`. Admin mengelolanya di `/admin/warteg`, termasuk koordinat lokasi. Di keranjang, pembeli memilih warteg tempat pesanan dibuat; daftar diurutkan dari yang terdekat memakai lokasi browser. Untuk database yang sudah ada, jalankan `php artisan migrate` lalu `php artisan db:seed --class=WartegSeeder`.

## Struktur

| Lokasi | Fungsi |
|---|---|
| `app/Models/Food.php` | Model Eloquent untuk tabel makanan |
| `app/Support/Menu.php` | Pembacaan katalog dan logika rekomendasi |
| `database/seeders/FoodSeeder.php` | Daftar hidangan dan nilai gizi contoh |
| `resources/views/` | Halaman dan komponen Blade |
| `public/css/warteg.css` | Gaya tampilan PickBahari |
