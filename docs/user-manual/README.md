# Sumber User Manual KakTutor

PDF jadinya ada di [`../User-Manual-KakTutor.pdf`](../User-Manual-KakTutor.pdf).

| File | Isi |
|------|-----|
| `manual.html` | Isi manual (HTML + CSS cetak A4). Edit file ini kalau ada perubahan. |
| `img/` | Screenshot aplikasi (desktop 1280 px, HP 390 px) dari data demo `php artisan migrate --seed`. |

## Mencetak ulang jadi PDF

1. Buka `manual.html` di Google Chrome (klik dua kali, atau seret ke jendela Chrome).
2. Tekan `Ctrl+P`.
3. Tujuan: **Simpan sebagai PDF**. Ukuran kertas: **A4**. Margin: **Default**.
4. Di *Setelan lainnya*: centang **Grafis latar belakang**, hilangkan centang **Header dan footer**.
5. Simpan sebagai `docs/User-Manual-KakTutor.pdf`.

Nomor halaman di Daftar Isi ditulis manual di `manual.html` (kolom `<span class="pg">`).
Kalau isi berubah sampai halamannya bergeser, cocokkan lagi nomornya dengan PDF hasil cetak.

## Mengganti screenshot

Ambil screenshot baru dengan nama file yang sama di folder `img/` (format JPG).
Untuk hasil yang konsisten, ambil setelah `php artisan migrate:fresh --seed`, di jendela selebar 1280 px untuk desktop
atau dengan mode perangkat 390 × 844 di DevTools untuk tampilan HP.

## Mencantumkan nama kelompok

Di bagian sampul `manual.html` ada blok `<div class="team">` yang sengaja dikosongkan.
Isi dengan nama anggota kelompok (contohnya ada di komentar HTML di dalamnya), lalu cetak ulang.
