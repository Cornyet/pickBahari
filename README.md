# PickBahari – Panduan Pengguna

PickBahari adalah aplikasi web untuk memilih lauk warteg sesuai selera, pantangan, dan anggaran, lalu memesannya di warteg mitra terdekat. Panduan ini menjelaskan cara memakai aplikasi, baik sebagai pembeli maupun sebagai admin warteg.

Catatan: pembayaran di aplikasi ini masih simulasi (bayar tunai saat pesanan diterima), dan data warteg serta nilai gizi adalah data contoh.

## Daftar Isi

1. [Menjalankan aplikasi](#1-menjalankan-aplikasi)
2. [Untuk pembeli](#2-untuk-pembeli)
3. [Untuk admin warteg](#3-untuk-admin-warteg)
4. [Pertanyaan umum](#4-pertanyaan-umum)

---

## 1. Menjalankan aplikasi

Bagian ini hanya perlu dilakukan sekali di komputer yang akan menjalankan aplikasi (Windows + XAMPP).

1. Nyalakan **MySQL** di XAMPP.
2. Buat database `pickbahari`. Caranya: buka phpMyAdmin, masuk ke tab **SQL**, lalu jalankan isi file `database/create_database.sql`.
3. Buka terminal di folder proyek, lalu jalankan:

   ```powershell
   composer install
   npm install
   copy .env.example .env
   php artisan key:generate
   php artisan migrate --seed
   ```

   Pengaturan bawaan memakai MySQL di `127.0.0.1:3306`, user `root`, password kosong. Kalau XAMPP kamu berbeda, ubah bagian `DB_` di file `.env`.

4. Jalankan dua perintah ini di dua terminal terpisah:

   ```powershell
   npm run dev
   ```

   ```powershell
   php artisan serve
   ```

5. Buka **http://127.0.0.1:8000** di browser.

---

## 2. Untuk pembeli

Menu di bagian atas halaman: **Beranda**, **Menu**, **Kuis Lauk**, **Keranjang**, dan **Profil**. Angka kecil di samping **Keranjang** menunjukkan jumlah porsi di keranjang.

### 2.1 Kuis Lauk (rekomendasi menu)

Buka **Kuis Lauk** untuk mendapat rekomendasi. Ada tiga pertanyaan:

1. **Seberapa lapar kamu?**
   - *Lapar banget*: rekomendasi paket nasi lengkap.
   - *Lapar sedikit*: rekomendasi lauk tambahan.
   - *Haus saja*: rekomendasi minuman.
2. **Mau yang pedas atau gurih?** Pilih rasa (Pedas, Gurih, atau Manis) dan pantangan:
   - *Bebas*: semua menu boleh.
   - *Tanpa Santan*: menu bersantan tidak ditampilkan.
   - *Vegetarian*: tanpa daging dan ikan.
3. **Berapa budget makanmu?**
   - *Hemat*: sampai Rp15.000
   - *Sedang*: sampai Rp25.000
   - *Santai*: sampai Rp40.000

Tekan **Lihat rekomendasi** untuk melihat hasilnya. Jawaban kuis juga dipakai oleh fitur Acak Piring.

Kalau tidak mau mengisi kuis, aplikasi memakai pilihan bawaan: rasa gurih, tanpa pantangan, budget Rp25.000.

### 2.2 Acak Piring ("terserah deh")

Fitur ini membuat satu piring acak berisi **nasi putih + lauk utama + sayur + sambal** yang muat di anggaranmu. Buka dari tombol **Acak lauk** atau alamat `/acak`.

- Tekan **Acak sekarang** (atau **Acak ulang**) untuk mendapat kombinasi baru. Lauk yang cocok dengan rasa pilihanmu lebih sering muncul.
- Kamu bisa mengganti batas anggaran langsung di halaman ini.
- Tekan **Kunci** pada lauk yang kamu suka, lalu acak lagi. Yang dikunci tidak akan berubah.
- Bagian ringkasan menunjukkan total harga dan sisa anggaran, atau tanda *Melebihi anggaran*.
- Tekan **Pakai piring ini** untuk memasukkan hasilnya ke keranjang.
  **Perhatian:** isi keranjang yang lama akan diganti dengan piring ini.

### 2.3 Melihat menu

Buka **Menu** untuk melihat semua hidangan. Kamu bisa menyaring daftar menu berdasarkan:

- nama (kotak pencarian),
- kategori (paket nasi, lauk hewani, lauk nabati, sayuran, gorengan, minuman, sambal),
- harga maksimal,
- tingkat pedas,
- rasa,
- pantangan.

Menu unggulan selalu tampil paling atas. Klik salah satu menu untuk melihat detailnya, termasuk foto, harga, dan informasi gizi per porsi.

Untuk memesan, tekan tombol **+** pada kartu menu (menambah 1 porsi), atau buka halaman detail, atur **Jumlah**, lalu tekan **Tambah ke Keranjang**. Satu menu maksimal 30 porsi per pesanan.

### 2.4 Keranjang dan memilih warteg

Buka **Keranjang** untuk mengecek pesananmu.

- Gunakan tombol **+** dan **−** untuk mengubah jumlah porsi, atau **Hapus** untuk mengeluarkan menu dari keranjang.
- Tekan **Tambah Menu** kalau masih mau memilih menu lain.
- Di bagian **Pilih Warteg Terdekat**, pilih warteg tempat pesananmu dibuat, lalu tekan **Pakai warteg ini**.
  Tekan **Urutkan dari lokasi saya** dan izinkan akses lokasi di browser supaya warteg terdekat tampil paling atas.

Kamu **wajib memilih warteg** sebelum bisa checkout. Hanya warteg yang sedang buka yang bisa dipilih. Daftar semua warteg mitra juga bisa dilihat di alamat `/warteg`.

Kalau sudah yakin, tekan **Lanjut ke Checkout**.

### 2.5 Checkout

Isi data berikut:

| Isian | Keterangan |
|---|---|
| Nama pemesan | Wajib |
| Nomor HP | Wajib, 8–24 karakter (angka, spasi, `+`, `-`, tanda kurung) |
| Cara menerima pesanan | **Ambil sendiri** di warteg, atau **Diantar ke alamat** |
| Alamat pengantaran | Wajib kalau memilih *Diantar ke alamat* |
| Catatan pesanan | Tidak wajib, maksimal 120 karakter (misalnya "sambal dipisah") |

Pembayaran: **bayar tunai saat pesanan diterima**. Cek ringkasan dan total, lalu tekan **Konfirmasi Pesanan**.

Setelah itu kamu akan melihat halaman konfirmasi dengan **nomor pesanan** (contoh: `WP-AB12CD`). Simpan nomor ini. Keranjang akan dikosongkan otomatis.

### 2.6 Profil, favorit, dan riwayat pesanan

Buka **Profil** untuk:

- menyimpan nama, nomor HP, dan email,
- melihat pilihan selera dari kuis,
- melihat daftar menu favorit.

Tekan **Riwayat pesanan** di halaman Profil untuk melihat 10 pesanan terakhirmu beserta **status terbarunya** dari warteg:

| Status | Arti |
|---|---|
| Tercatat | Pesanan sudah masuk, belum diproses warteg |
| Diproses | Warteg sedang menyiapkan pesanan |
| Siap diambil / Siap diantar | Pesanan sudah siap |
| Selesai | Pesanan sudah diterima |

Tekan **Pesan lagi** pada salah satu riwayat untuk memasukkan isi pesanan lama ke keranjang lagi.

---

## 3. Untuk admin warteg

### 3.1 Masuk sebagai admin

Buka **http://127.0.0.1:8000/admin/login**.

Akun demo:

- Username: `admin`
- Password: `pass`

Ganti password ini kalau aplikasi dipakai di luar keperluan tugas. Setelah 10 kali gagal login dalam satu menit, coba lagi beberapa saat kemudian.

### 3.2 Mengelola pesanan masuk

Halaman pertama setelah login adalah daftar pesanan. Gunakan tab di atas untuk menyaring:

- **Aktif**: semua pesanan yang belum selesai. Pesanan yang paling lama menunggu ada di paling atas.
- **Tercatat**, **Diproses**, **Siap**, **Selesai**: pesanan dengan status tersebut.

Setiap pesanan menampilkan nomor pesanan, nama dan nomor HP pembeli, warteg, isi pesanan, catatan, cara pengambilan, dan alamat (kalau diantar).

Untuk memajukan status, tekan tombol pada pesanan:

1. **Proses pesanan**: Tercatat → Diproses
2. **Tandai siap diambil** / **Tandai siap diantar**: Diproses → Siap
3. **Tandai selesai**: Siap → Selesai

Status hanya bisa maju satu langkah dan tidak bisa dimundurkan, jadi pastikan sebelum menekan tombol. Pembeli bisa melihat status terbaru di halaman Riwayat mereka.

### 3.3 Mengelola menu (`/admin/menu`)

Di halaman ini admin bisa **menambah**, **mengubah**, dan **menghapus** menu. Isian yang ada:

| Isian | Keterangan |
|---|---|
| Nama | Wajib, tidak boleh sama dengan menu lain |
| Deskripsi | Tidak wajib, maksimal 255 karakter |
| Kategori | Paket Nasi, Nasi, Lauk Hewani, Lauk Nabati, Sayuran, Gorengan, Minuman, Sambal |
| Harga | Dalam rupiah, tanpa titik |
| Rasa | Pedas, gurih, atau manis |
| Tingkat pedas | 0 (tidak pedas) sampai 3 |
| Kalori dan nilai gizi lain | Per porsi |
| Bersantan | Centang kalau menu memakai santan (disembunyikan dari pilihan *Tanpa Santan*) |
| Vegetarian | Centang kalau tanpa daging dan ikan |
| Unggulan | Centang supaya menu tampil paling atas di halaman Menu |

Hal yang perlu diperhatikan:

- Menu yang sudah dihapus tidak bisa dikembalikan dari aplikasi.
- Harga **Nasi putih** dipakai oleh fitur Acak Piring, jadi jangan dihapus.
- Foto menu diambil dari `public/images/menu/{slug}.jpg`. Kalau menambah menu baru dan ingin ada fotonya, simpan foto dengan nama yang sesuai slug menu tersebut.

### 3.4 Mengelola warteg mitra (`/admin/warteg`)

Di halaman ini admin bisa menambah, mengubah, dan menghapus warteg. Isian yang ada:

| Isian | Keterangan |
|---|---|
| Nama | Wajib, tidak boleh sama dengan warteg lain |
| Area | Wajib (misalnya nama kelurahan atau daerah) |
| Alamat, deskripsi | Tidak wajib |
| Telepon | Tidak wajib, format sama seperti nomor HP pembeli |
| Latitude, longitude | Wajib, dipakai untuk mengurutkan warteg terdekat. Bisa disalin dari Google Maps (klik kanan di lokasi, lalu klik angka koordinatnya) |
| Buka | Centang kalau warteg sedang menerima pesanan |

Warteg yang tidak dicentang **Buka** tidak muncul di pilihan pembeli. Cara ini lebih aman daripada menghapus warteg kalau warteg hanya tutup sementara.

### 3.5 Keluar

Tekan **Keluar** di halaman admin.

---

## 4. Pertanyaan umum

**Keranjang, favorit, atau riwayat saya hilang.**
Data pembeli disimpan per sesi browser, bukan per akun. Kalau kamu ganti browser, memakai mode penyamaran, atau menghapus cookie, data tersebut tidak akan terbawa.

**Tombol checkout tidak bisa dipakai / saya dikembalikan ke keranjang.**
Pastikan keranjang tidak kosong dan kamu sudah memilih warteg yang sedang buka.

**Urutan warteg tidak berubah saat menekan "Urutkan dari lokasi saya".**
Browser perlu izin lokasi. Izinkan akses lokasi lalu coba lagi.

**Hasil Acak Piring melebihi anggaran.**
Kalau tidak ada kombinasi yang muat, aplikasi memilih menu termurah. Coba naikkan anggaran atau lepas kunci pada lauk yang mahal.

**Menu demo terhapus dan ingin dikembalikan.**
Jalankan `php artisan db:seed --class=FoodSeeder`. Untuk warteg contoh, jalankan `php artisan db:seed --class=WartegSeeder`. Data yang sudah ada tidak akan ditimpa.
