# TA_PAW_Kelompok3 — Pengembangan Fitur TiketWar

## Anggota Kelompok 3
- **Eugenia Enggarista Angling Danuparasti** (`240712747`) — Fitur
- **Hilary Nezcha Audy** (`240712762`) — Fitur H (Poster Konser)
- **Lidia Yesi Prigita** (`240712764`) — Fitur 

## Kebijakan & Ketentuan Fitur
- **Fitur H (Poster Konser):** Format gambar yang diterima adalah `jpg`, `jpeg`, `png`, dan `webp` dengan ukuran maksimal **2 MB** (`2048 KB`). Konser tanpa poster menampilkan gambar pengganti (*placeholder*).
- *(Kebijakan Fitur C dan Fitur F ditambahkan oleh masing-masing penanggung jawab).*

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