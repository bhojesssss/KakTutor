# PLANNING — KakTutor (nama sementara)

> Platform **peer tutoring**: mahasiswa yang butuh bantuan mata kuliah (Calculus, Algoritma, Basis Data, dll.)
> bisa cari tutor (kakak tingkat / asisten), lihat fee, jadwal, dan rating, lalu booking beberapa sesi dan bayar.

---

## 1. Latar Belakang Masalah

- Mahasiswa yang kesulitan di satu matkul biasanya cari tutor lewat chat grup atau story IG. Info harga, jadwal kosong,
  dan kualitas tutornya tidak jelas.
- Kakak tingkat yang jago di satu matkul mau dapat penghasilan tambahan, tapi repot mengatur jadwal dan menagih bayaran.
- Pembayaran langsung antar orang rawan masalah (murid tidak bayar, tutor tidak datang).

**Solusi:** satu web tempat tutor memasang profil, matkul, fee, dan slot jadwal. Murid memilih slot (jumlah slot = jumlah
sesi), membayar ke platform, admin memverifikasi pembayaran, lalu sesi berjalan dan murid memberi review.

**Kenapa ide ini cocok untuk tugas:** target penggunanya ada di sekitar kita (teman sekelas sebagai murid, kakak tingkat
sebagai tutor), jadi evaluasi dengan pengguna asli gampang dilakukan.

---

## 2. Role Pengguna

| Role | Yang bisa dilakukan |
|---|---|
| **Murid (student)** | Cari & filter tutor, lihat profil tutor, booking banyak sesi, bayar (upload bukti), batalkan booking, kasih review |
| **Tutor** | Lengkapi profil & matkul yang diajar, tunggu approval admin, kelola slot jadwal, lihat booking masuk, isi link meeting / lokasi, tandai sesi selesai |
| **Admin** | Kelola mata kuliah, approve/reject tutor, verifikasi pembayaran, kelola user, lihat semua booking & statistik |

Saat register, user memilih: "Saya mau belajar" (murid) atau "Saya mau jadi tutor". Akun admin dibuat lewat seeder.

---

## 3. Alur Utama (Transaksi)

```
Murid pilih tutor → pilih matkul + centang beberapa slot → Booking dibuat
        │  (status: MENUNGGU PEMBAYARAN, slot langsung terkunci)
        ▼
Murid pilih metode (transfer bank / e-wallet, simulasi) + upload bukti
        │  (status: MENUNGGU VERIFIKASI)
        ▼
Admin cek bukti ──ditolak──► kembali ke MENUNGGU PEMBAYARAN (dengan catatan alasan)
        │ diterima
        ▼
TERKONFIRMASI → tutor isi link meeting / lokasi → sesi berjalan
        ▼
Tutor tandai SELESAI → murid bisa kasih rating & review

(Kapan pun sebelum terkonfirmasi, murid bisa BATALKAN → slot dilepas lagi)
```

Anti double-booking: pembuatan booking memakai `DB::transaction` + `lockForUpdate()` pada slot, jadi dua murid tidak bisa
mengambil slot yang sama secara bersamaan.

---

## 4. Pemetaan ke Requirement Tugas

| Requirement | Implementasi |
|---|---|
| Laravel 12 + MySQL | Laravel 12.61, MariaDB (XAMPP) port 3307, database `aol` |
| ≥ 4 fitur CRUD | (1) Mata Kuliah – admin · (2) Slot Jadwal – tutor · (3) Profil Tutor + matkul – tutor · (4) Booking – murid · (5) Review – murid · (6) User – admin |
| ≥ 1 fitur transaksi | Booking multi-sesi + Pembayaran (upload bukti, verifikasi admin) |
| Auth & Authorization via Middleware | Login/register manual (tanpa Breeze), middleware `auth`, `guest`, `role:admin\|tutor\|student`, `tutor.approved`; Policy untuk kepemilikan data (tutor hanya bisa ubah slot miliknya, murid hanya lihat booking miliknya) |
| Validasi semua form | Form Request class per form, error tampil di bawah input (`is-invalid`), nilai lama tetap terisi (`old()`) |
| Notifikasi sukses/error | Flash message session → alert/toast Bootstrap di layout |
| Responsive & mobile-friendly | Bootstrap 5.0.2 (dari `public/bootstrap-5.0.2-dist`), navbar collapse, sidebar dashboard jadi offcanvas di HP |
| ≥ 2 bahasa (Laravel Localization) | Indonesia (default) + English, file `lang/id/*.php` & `lang/en/*.php` termasuk pesan validasi, tombol ganti bahasa di navbar, middleware `SetLocale` |
| Tanpa Livewire & Filament | Murni Blade + Controller + sedikit JavaScript biasa |
| Evaluasi akhir | Uji coba ke murid & tutor asli + kuesioner SUS (lihat bagian 9) |
| Dokumentasi PDF | User Manual (lihat bagian 10) |

---

## 5. Desain Database

```
users ──1:1── tutor_profiles ──M:N── subjects        (pivot: subject_tutor_profile)
  │                 │
  │                 ├──1:N── schedules (slot) ──N:1── bookings
  │                 │
  └──1:N── bookings ┴──1:N── payments
              │
              └──1:1── reviews
```

| Tabel | Kolom penting |
|---|---|
| `users` | name, email (unique), password, role `enum(admin, tutor, student)`, phone, avatar |
| `subjects` | name, slug (unique), description, is_active |
| `tutor_profiles` | user_id (unique), headline, bio, education, price_per_session, session_duration (60/90/120 menit), teaching_mode `enum(online, offline, both)`, location, status `enum(pending, approved, rejected)`, rejection_reason |
| `subject_tutor_profile` | subject_id, tutor_profile_id |
| `schedules` | tutor_profile_id, date, start_time, end_time, booking_id (nullable, null = slot masih kosong) · unique(tutor_profile_id, date, start_time) |
| `bookings` | code (mis. `BK-20261211-0001`), student_id, tutor_profile_id, subject_id, session_count, price_per_session, total_price, status `enum(pending_payment, waiting_verification, confirmed, completed, cancelled)`, notes (topik yang mau dipelajari), meeting_link / location, cancel_reason |
| `payments` | booking_id, amount, method `enum(bank_transfer, ewallet)`, proof_path, status `enum(pending, verified, rejected)`, admin_note, verified_by, verified_at |
| `reviews` | booking_id (unique), student_id, tutor_profile_id, rating (1–5), comment |

Status disimpan sebagai PHP Enum (`app/Enums/BookingStatus.php`, dll.) dengan label yang ikut diterjemahkan.

---

## 6. Halaman

**Publik**
- Beranda: hero + search matkul, matkul populer, tutor rating tertinggi, "cara kerja" 3 langkah
- Daftar tutor: filter matkul, rentang harga, mode online/offline; sort rating/harga; pagination
- Detail tutor: profil, matkul, review, slot kosong + form booking
- Login, Register (pilih peran)

**Murid** — Dashboard (sesi terdekat), Booking Saya (list + detail dengan timeline status, bayar, batal, review), Profil

**Tutor** — Dashboard (sesi terdekat, total pendapatan), Profil Tutor & Matkul, Slot Jadwal (CRUD, bisa bikin beberapa slot sekaligus), Booking Masuk (isi link meeting, tandai selesai), Review Diterima

**Admin** — Dashboard (jumlah user, tutor pending, pembayaran pending, total transaksi), Mata Kuliah (CRUD), Verifikasi Tutor, Verifikasi Pembayaran, Kelola User (CRUD), Semua Booking

---

## 7. Struktur Kode

```
app/
  Enums/            BookingStatus, PaymentStatus, TutorStatus, UserRole, TeachingMode
  Http/
    Controllers/    HomeController, TutorBrowseController, LocaleController
      Auth/         LoginController, RegisterController
      Student/      BookingController, PaymentController, ReviewController
      Tutor/        DashboardController, ProfileController, ScheduleController, BookingController
      Admin/        DashboardController, SubjectController, UserController, TutorApprovalController, PaymentVerificationController, BookingController
    Middleware/     RoleMiddleware, EnsureTutorApproved, SetLocale
    Requests/       satu Form Request per form
  Models/           User, Subject, TutorProfile, Schedule, Booking, Payment, Review
  Policies/         BookingPolicy, SchedulePolicy, ReviewPolicy
lang/
  id/  en/          auth, validation, pagination, passwords + file teks aplikasi per modul
resources/views/
  layouts/          app (publik), dashboard (sidebar per role)
  partials/         navbar, flash, footer, language switcher
  home, tutors/, auth/, student/, tutor/, admin/
public/
  bootstrap-5.0.2-dist/   (sudah ada)
  css/app.css             gaya tambahan
database/seeders/   admin, 8 matkul, 6 tutor (approved + 1 pending), 10 murid, slot 2 minggu ke depan, booking di berbagai status, review
```

Catatan teknis:
- **Tidak memakai Vite/Tailwind** bawaan template. Bootstrap dan CSS dipanggil langsung lewat `asset()`, jadi tidak perlu `npm run dev`.
- Bootstrap Icons disimpan lokal di `public/` supaya demo tetap jalan tanpa internet.
- Ekstensi PHP `intl` dan `gd` tidak aktif di XAMPP ini → format Rupiah pakai helper `number_format`, upload gambar disimpan apa adanya (tanpa resize).
- Upload (avatar, bukti bayar) ke disk `public` → perlu `php artisan storage:link`.
- Timezone aplikasi diset ke `Asia/Jakarta`.
- `php artisan db:show` error soal `performance_schema` itu bawaan MariaDB XAMPP, koneksinya sendiri normal.

---

## 8. Tahapan Pengerjaan

| Fase | Isi | Hasil yang bisa dicek | Status |
|---|---|---|---|
| 1. Fondasi | Layout Bootstrap, navbar responsive, flash message, localization ID/EN + switcher, register/login/logout, role middleware | Bisa daftar, login sesuai role, ganti bahasa | Selesai |
| 2. Data master | Semua migration, model + relasi, enum, seeder; Admin CRUD Mata Kuliah & User | `migrate --seed` jalan, admin bisa kelola matkul & user | Selesai |
| 3. Sisi tutor | Profil tutor + matkul, approval admin, CRUD slot jadwal | Tutor baru pending → di-approve → bisa bikin slot | Selesai |
| 4. Cari & booking | Daftar tutor + filter, detail tutor, booking multi-slot (transaction + lock) | Murid bisa booking 3 sesi, slot langsung hilang dari daftar | Selesai |
| 5. Pembayaran | Upload bukti, verifikasi/tolak admin, batal booking, link meeting, tandai selesai | Alur status lengkap dari bayar sampai selesai | Selesai |
| 6. Review & dashboard | Rating/review, rata-rata rating di profil, statistik per role | Rating muncul di kartu tutor | Selesai |
| 7. Polish | Cek tampilan di HP, lengkapi terjemahan, empty state, cek semua validasi & otorisasi | Siap diuji pengguna | Selesai |
| 8. Evaluasi & dokumen | Uji coba pengguna, perbaikan dari feedback, User Manual PDF | Laporan evaluasi + PDF | Sebagian: PDF & kit evaluasi siap, uji coba pengguna belum |

**Opsional kalau waktu cukup:** notifikasi lonceng in-app (Laravel Database Notifications), auto-batal booking yang belum
dibayar dalam 24 jam (scheduler), halaman feedback in-app untuk evaluasi.

---

## 9. Rencana Evaluasi (Requirement 7)

- **Peserta:** minimal 5 mahasiswa sebagai murid + 2–3 kakak tingkat sebagai tutor.
- **Skenario tugas:**
  - Murid: daftar → cari tutor Calculus → booking 2 sesi → upload bukti bayar → setelah selesai kasih review.
  - Tutor: daftar → lengkapi profil → bikin slot → isi link meeting → tandai sesi selesai.
- **Instrumen:** Google Form berisi System Usability Scale (SUS, 10 pertanyaan, skor 0–100) + pertanyaan terbuka (apa yang
  membingungkan, fitur yang kurang).
- **Output:** rata-rata skor SUS, rangkuman feedback, dan daftar perbaikan yang dilakukan setelah uji coba.
- **Kit uji coba:** dokumen "Kit evaluasi pengguna KakTutor" (Claude Docs) berisi persiapan, skenario tugas, lembar
  observasi, kuesioner SUS, rumus skor Google Sheets, dan template laporan evaluasi.

---

## 10. Isi User Manual (PDF)

1. Deskripsi aplikasi & masalah yang diselesaikan
2. Fitur utama per role
3. Panduan instalasi: XAMPP, `composer install`, salin `.env`, `php artisan key:generate`, `php artisan migrate --seed`,
   `php artisan storage:link`, `php artisan serve`
4. Panduan penggunaan langkah demi langkah (murid, tutor, admin)
5. Screenshot setiap halaman penting (desktop + mobile)
6. Akun demo dari seeder

---

## 11. Keputusan yang Perlu Disetujui

| Keputusan | Usulan default |
|---|---|
| Target pengguna | Peer tutoring mahasiswa (bukan les SD–SMA umum) |
| Pembayaran | Simulasi transfer/e-wallet + upload bukti, diverifikasi admin (bukan payment gateway sungguhan) |
| Sistem jadwal | Tutor membuat slot tanggal + jam; 1 slot = 1 sesi |
| Satu user satu role | Ya (tutor tidak sekaligus jadi murid) |
| Nama aplikasi | KakTutor (bisa diganti kapan saja lewat `APP_NAME`) |
