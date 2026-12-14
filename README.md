# TA_PAW_Kelompok3 — Pengembangan Fitur TiketWar

## Anggota Kelompok 3
- **Eugenia Enggarista Angling Danuparasti** (`240712747`) — Fitur F (Grafik dan Ekspor Laporan)
- **Hilary Nezcha Audy** (`240712762`) — Fitur H (Poster Konser)
- **Lidia Yesi Prigita** (`240712764`) — Fitur C (Kode Promo/diskon)

## Kebijakan & Ketentuan Fitur
- **Fitur H (Poster Konser):** Format gambar yang diterima adalah `jpg`, `jpeg`, `png`, dan `webp` dengan ukuran maksimal **2 MB** (`2048 KB`). Konser tanpa poster menampilkan gambar pengganti (*placeholder*).
- **Fitur F (Grafik dan Ekspor Laporan):** Halaman laporan menampilkan grafik jumlah tiket terjual per konser dan jumlah pesanan berdasarkan status. Ringkasan dan grafik mengikuti filter status serta rentang tanggal yang aktif. Pendapatan hanya dihitung dari pesanan berstatus `lunas`. Data laporan dapat diunduh dalam format CSV yang kompatibel dengan Microsoft Excel, dan ekspor mengikuti filter yang diterapkan.
- **Fitur C (Kode Promo/diskon):**
 **Manajemen Promo Admin (`/promo`):** Admin dapat menambah, mengubah, mengaktifkan/menonaktifkan, dan menghapus kode promo dengan tipe diskon nominal (`Rp`) maupun persen (`%`), kuota pemakaian, serta rentang tanggal berlaku (`berlaku_mulai` – `berlaku_sampai`).
 **Validasi & Perhitungan Server:** Validasi status aktif, masa berlaku, sisa kuota, dan perhitungan potongan dilakukan di sisi server dalam transaksi database (`lockForUpdate`), baik melalui web maupun endpoint API (`POST /api/konser/{konser}/pesanan`). Total akhir dibatasi minimal `Rp0` agar tidak pernah bernilai negatif.
 **Pembatalan & Laporan:** Jika pesanan berstatus `menunggu_bayar` dibatalkan, kuota pemakaian kode promo otomatis dikembalikan. Halaman laporan, PDF, dan ekspor CSV mencatat total pendapatan bersih setelah potongan diskon.

## Cara Menjalankan Proyek
1. Nyalakan **MySQL** di XAMPP dan buat database kosong bernama `tiketwar`.
2. Masuk ke folder backend (`cd tiketwar`), lalu jalankan:
   ```bash
   composer install
   copy .env.example .env
   php artisan key:generate
   php artisan migrate:fresh --seed
   php artisan storage:link
   php artisan serve

## Cara Membuat Akun Admin
1. Buka file `tiketwar/.env`.
2. Atur `ADMIN_EMAIL` dan `ADMIN_PASSWORD` sesuai keinginan masing-masing.
3. Pastikan proses `php artisan migrate:fresh --seed` sudah dijalankan.
4. Jalankan Laravel dengan `php artisan serve`.
5. Buka halaman login dan masuk menggunakan email serta password yang telah dikonfigurasi.