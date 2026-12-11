<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\PaymentProofController;
use App\Http\Controllers\Student;
use App\Http\Controllers\Tutor;
use App\Http\Controllers\TutorBrowseController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman publik
|--------------------------------------------------------------------------
*/
Route::get('/', HomeController::class)->name('home');
Route::get('/lang/{locale}', LocaleController::class)->name('locale.switch');

// Cari tutor & profil tutor (bisa dilihat tamu; booking butuh login sebagai murid)
Route::get('/tutors', [TutorBrowseController::class, 'index'])->name('tutors.index');
Route::get('/tutors/{tutorProfile}', [TutorBrowseController::class, 'show'])->name('tutors.show');

/*
|--------------------------------------------------------------------------
| Tamu (belum login)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');

    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->name('register.store');
});

/*
|--------------------------------------------------------------------------
| Semua user yang sudah login
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::get('/account', [AccountController::class, 'edit'])->name('account.edit');
    Route::put('/account', [AccountController::class, 'update'])->name('account.update');
    Route::put('/account/password', [AccountController::class, 'updatePassword'])->name('account.password');
    Route::delete('/account/avatar', [AccountController::class, 'destroyAvatar'])->name('account.avatar.destroy');

    // Bukti bayar (disk privat): admin & murid pemilik, dicek lewat PaymentPolicy
    Route::get('/payments/{payment}/proof', PaymentProofController::class)->name('payments.proof');

    /*
    | Admin
    */
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', Admin\DashboardController::class)->name('dashboard');

        // CRUD Mata Kuliah & Pengguna
        Route::resource('subjects', Admin\SubjectController::class)->except('show');
        Route::resource('users', Admin\UserController::class)->except('show');

        // Verifikasi profil tutor
        Route::get('/tutors', [Admin\TutorVerificationController::class, 'index'])->name('tutors.index');
        Route::get('/tutors/{tutorProfile}', [Admin\TutorVerificationController::class, 'show'])->name('tutors.show');
        Route::patch('/tutors/{tutorProfile}/approve', [Admin\TutorVerificationController::class, 'approve'])->name('tutors.approve');
        Route::patch('/tutors/{tutorProfile}/reject', [Admin\TutorVerificationController::class, 'reject'])->name('tutors.reject');

        // Verifikasi pembayaran
        Route::get('/payments', [Admin\PaymentController::class, 'index'])->name('payments.index');
        Route::get('/payments/{payment}', [Admin\PaymentController::class, 'show'])->name('payments.show');
        Route::patch('/payments/{payment}/approve', [Admin\PaymentController::class, 'approve'])->name('payments.approve');
        Route::patch('/payments/{payment}/reject', [Admin\PaymentController::class, 'reject'])->name('payments.reject');

        // Semua booking (pantau & batalkan)
        Route::get('/bookings', [Admin\BookingController::class, 'index'])->name('bookings.index');
        Route::get('/bookings/{booking}', [Admin\BookingController::class, 'show'])->name('bookings.show');
        Route::patch('/bookings/{booking}/cancel', [Admin\BookingController::class, 'cancel'])->name('bookings.cancel');
    });

    /*
    | Tutor
    */
    Route::middleware('role:tutor')->prefix('tutor')->name('tutor.')->group(function () {
        Route::get('/dashboard', Tutor\DashboardController::class)->name('dashboard');

        // Profil tutor (isi -> diverifikasi admin)
        Route::get('/profile', [Tutor\ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [Tutor\ProfileController::class, 'update'])->name('profile.update');

        // Booking masuk: isi link meeting & tandai selesai.
        // Sengaja di luar 'tutor.approved': kalau admin mencabut status tutor, booking yang
        // sudah dibayar murid tetap harus bisa dilayani sampai selesai.
        Route::get('/bookings', [Tutor\BookingController::class, 'index'])->name('bookings.index');
        Route::get('/bookings/{booking}', [Tutor\BookingController::class, 'show'])->name('bookings.show');
        Route::patch('/bookings/{booking}/meeting', [Tutor\BookingController::class, 'updateMeeting'])->name('bookings.meeting');
        Route::patch('/bookings/{booking}/complete', [Tutor\BookingController::class, 'complete'])->name('bookings.complete');

        // Ulasan dari murid
        Route::get('/reviews', Tutor\ReviewController::class)->name('reviews.index');

        // Slot jadwal: hanya untuk tutor yang sudah diverifikasi
        Route::middleware('tutor.approved')->group(function () {
            Route::resource('schedules', Tutor\ScheduleController::class)->except('show');
        });
    });

    /*
    | Murid
    */
    Route::middleware('role:student')->prefix('student')->name('student.')->group(function () {
        Route::get('/dashboard', Student\DashboardController::class)->name('dashboard');

        // Booking (transaksi)
        Route::get('/bookings', [Student\BookingController::class, 'index'])->name('bookings.index');
        Route::post('/bookings', [Student\BookingController::class, 'store'])->name('bookings.store');
        Route::get('/bookings/{booking}', [Student\BookingController::class, 'show'])->name('bookings.show');
        Route::patch('/bookings/{booking}/cancel', [Student\BookingController::class, 'cancel'])->name('bookings.cancel');
        Route::post('/bookings/{booking}/payment', [Student\PaymentController::class, 'store'])->name('bookings.payment');

        // Ulasan (CRUD) untuk booking yang sudah selesai
        Route::get('/reviews', [Student\ReviewController::class, 'index'])->name('reviews.index');
        Route::post('/bookings/{booking}/review', [Student\ReviewController::class, 'store'])->name('reviews.store');
        Route::get('/reviews/{review}/edit', [Student\ReviewController::class, 'edit'])->name('reviews.edit');
        Route::put('/reviews/{review}', [Student\ReviewController::class, 'update'])->name('reviews.update');
        Route::delete('/reviews/{review}', [Student\ReviewController::class, 'destroy'])->name('reviews.destroy');
    });
});

/*
| URL yang tidak dikenal tetap lewat middleware web (session + bahasa),
| supaya halaman 404 tampil dalam bahasa pilihan user.
*/
Route::fallback(fn () => abort(404));
