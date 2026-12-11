# KakTutor

Aplikasi web *peer tutoring*: mahasiswa memesan sesi belajar privat dengan kakak tingkat yang menguasai mata kuliahnya.
Murid mencari tutor, booking beberapa slot sekaligus, mengunggah bukti bayar, lalu memberi ulasan. Tutor membuka slot
jadwal dan mengisi link meeting. Admin memverifikasi tutor dan pembayaran.

Dibuat untuk tugas AOL Web Programming dengan Laravel 12, MySQL/MariaDB, dan Bootstrap 5 (tanpa Livewire atau Filament).

**Panduan lengkap (instalasi, cara pakai per peran, screenshot):** [`docs/User-Manual-KakTutor.pdf`](docs/User-Manual-KakTutor.pdf)

## Fitur

| Peran | Fitur |
|-------|-------|
| Murid | Cari tutor (filter mata kuliah, mode, fee), booking 1–8 sesi dalam satu transaksi, unggah bukti bayar, batalkan booking, rating & ulasan |
| Tutor | Profil tutor (diverifikasi admin), slot jadwal termasuk ulangi tiap minggu, link meeting/lokasi, tandai selesai, dashboard pendapatan & ulasan |
| Admin | Verifikasi tutor & pembayaran, pantau dan batalkan booking, CRUD mata kuliah & pengguna, dashboard transaksi |
| Semua | Bahasa Indonesia & English, tampilan responsif, notifikasi sukses/gagal, pembatalan otomatis booking yang tidak dibayar |

## Instalasi (Windows + XAMPP)

Kebutuhan: XAMPP (PHP 8.2+ dan MySQL/MariaDB) dan Composer. Node.js tidak diperlukan.

1. Nyalakan **MySQL** di XAMPP, lalu buat database `kaktutor` lewat phpMyAdmin.
2. Di folder proyek, jalankan:

   ```
   composer install
   copy .env.example .env
   ```

3. Buka `.env` dan sesuaikan `DB_PORT` (bawaan XAMPP `3306`) serta `DB_PASSWORD` kalau perlu.
4. Lanjutkan:

   ```
   php artisan key:generate
   php artisan migrate --seed
   php artisan storage:link
   php artisan serve
   ```

5. Buka http://127.0.0.1:8000.

Untuk membuka dari HP di Wi-Fi yang sama, jalankan `php artisan serve --host=0.0.0.0 --port=8000`, lalu buka
`http://<IP-laptop>:8000` (lihat IP dengan `ipconfig`). Masalah instalasi yang umum dibahas di Bab 3 User Manual.

## Akun demo

Dibuat oleh `php artisan migrate --seed`. Kata sandi semua akun: `password`.

| Peran | Email | Kondisi |
|-------|-------|---------|
| Admin | `admin@kaktutor.test` | Ada bukti bayar dan profil tutor yang menunggu dicek |
| Murid | `murid@kaktutor.test` | Punya booking di setiap status |
| Tutor | `tutor@kaktutor.test` | Terverifikasi, punya slot, booking, dan ulasan |
| Tutor | `tutor.baru@kaktutor.test` | Baru daftar, belum isi profil |
| Tutor | `yoga@kaktutor.test` | Menunggu verifikasi |
| Tutor | `bayu@kaktutor.test` | Profil ditolak |

Data demo bisa dikembalikan ke kondisi awal dengan `php artisan migrate:fresh --seed` (**semua data dihapus**).

## Perintah lain

| Perintah | Fungsi |
|----------|--------|
| `php artisan bookings:expire` | Membatalkan booking yang lewat batas bayar (otomatis juga dicek setiap halaman dibuka) |
| `php artisan schedule:work` | Menjalankan pengecekan di atas setiap menit di latar belakang |

Sebelum dipakai orang lain (misalnya saat uji coba pengguna), ubah `APP_DEBUG=false` di `.env`.

## Dokumen

- [`docs/User-Manual-KakTutor.pdf`](docs/User-Manual-KakTutor.pdf): User Manual. Sumbernya ada di [`docs/user-manual/`](docs/user-manual/).
- [`PLANNING.md`](PLANNING.md): rencana, desain database, dan pemetaan ke requirement tugas.
