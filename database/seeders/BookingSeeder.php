<?php

namespace Database\Seeders;

use App\Enums\BookingStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Enums\TeachingMode;
use App\Enums\UserRole;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Schedule;
use App\Models\Subject;
use App\Models\TutorProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

/**
 * Contoh booking di semua status, lengkap dengan pembayaran dan ulasan,
 * supaya setiap halaman punya data saat demo.
 */
class BookingSeeder extends Seeder
{
    private const DEMO_PROOF = 'payment-proofs/contoh-bukti-transfer.svg';

    private User $admin;

    private int $sequence = 0;

    /** Penanda tanggal slot lampau per tutor, supaya slot tidak bentrok. */
    private array $pastCursor = [];

    public function run(): void
    {
        $this->admin = User::where('role', UserRole::Admin)->firstOrFail();
        $this->storeDemoProof();

        $tutors = TutorProfile::approved()->with('user')->get()->keyBy(fn ($t) => $t->user->email);
        $budi = User::where('email', 'murid@kaktutor.test')->firstOrFail();
        $others = User::where('role', UserRole::Student)->whereKeyNot($budi->id)->get();

        $rani = $tutors['tutor@kaktutor.test'];
        $fajar = $tutors['fajar@kaktutor.test'];
        $nadia = $tutors['nadia@kaktutor.test'];
        $kevin = $tutors['kevin@kaktutor.test'];
        $salsa = $tutors['salsa@kaktutor.test'];

        // Sesi kemarin sudah berlangsung tapi tutor belum menandai selesai (untuk demo "Tandai Selesai").
        $doneSlots = $this->pastSlots($rani, 1);
        $this->booking($others[2], $rani, 'Calculus I', $doneSlots, BookingStatus::Confirmed, [
            'created_at' => $doneSlots->first()->date->copy()->subDays(2)->setTime(18, 0),
            'notes' => 'Latihan soal turunan berantai.',
            'payment' => PaymentStatus::Verified,
        ]);

        /*
        | Booking milik murid demo (Budi) - satu untuk setiap status
        */
        // Selesai tapi belum diulas (untuk demo "Tulis ulasan").
        $this->completed($budi, $nadia, 'Data Structures', 2, null, null, 'Mau paham linked list dan stack.');
        $this->completed($budi, $rani, 'Calculus I', 2, 5, 'Penjelasannya runtut dan sabar banget. Akhirnya paham integral parsial!', 'Mau latihan soal integral untuk UTS.');

        $this->booking($budi, $fajar, 'Database Systems', $this->futureSlots($fajar, 1), BookingStatus::Confirmed, [
            'mode' => 'offline',
            'notes' => 'Bingung normalisasi sampai 3NF.',
            'meeting_location' => $fajar->location,
            'payment' => PaymentStatus::Verified,
        ]);

        $this->booking($budi, $nadia, 'Algorithm & Programming', $this->futureSlots($nadia, 2), BookingStatus::WaitingVerification, [
            'notes' => 'Tolong bantu soal rekursi dan array 2 dimensi.',
            'payment' => PaymentStatus::Pending,
        ]);

        $this->booking($budi, $kevin, 'Statistics & Probability', $this->futureSlots($kevin, 1), BookingStatus::PendingPayment, [
            'mode' => 'offline',
            'notes' => 'Persiapan kuis distribusi normal.',
        ]);

        $this->booking($budi, $salsa, 'Computer Networks', $this->futureSlots($salsa, 1, 3), BookingStatus::Cancelled, [
            'cancel_reason' => 'Jadwal bentrok dengan kelas pengganti.',
        ]);

        /*
        | Booking murid lain
        */
        // Pembayaran yang sudah pernah ditolak, lalu murid belum upload ulang.
        $rejected = $this->booking($others[0], $rani, 'Linear Algebra', $this->futureSlots($rani, 2, 2), BookingStatus::PendingPayment, [
            'notes' => 'Eigenvalue dan eigenvector.',
        ]);
        $this->payment($rejected, PaymentStatus::Rejected, now()->subHours(3), 'Nominal transfer tidak sesuai dengan total tagihan.');

        // Pembayaran lain yang menunggu dicek admin.
        $this->booking($others[1], $salsa, 'Web Programming', $this->futureSlots($salsa, 2), BookingStatus::WaitingVerification, [
            'payment' => PaymentStatus::Pending,
        ]);

        // Booking selesai + ulasan, supaya setiap tutor punya rating.
        $reviews = [
            [$rani, 'Discrete Mathematics', 5, 'Materi graf jadi gampang dipahami. Recommended!'],
            [$rani, 'Calculus I', 4, 'Enak diajarin, cuma kadang agak cepat.'],
            [$fajar, 'Database Systems', 5, 'Query join yang tadinya bikin pusing sekarang lancar.'],
            [$fajar, 'Web Programming', 4, 'Bantu banget buat tugas besar Laravel.'],
            [$nadia, 'Data Structures', 5, 'Live coding-nya membantu, jadi ngerti cara kerja linked list.'],
            [$nadia, 'Object Oriented Programming', 5, 'Contoh kasusnya relevan sama tugas kuliah.'],
            [$nadia, 'Algorithm & Programming', 4, null],
            [$kevin, 'Statistics & Probability', 4, 'Ringkasan materinya rapi dan gampang diulang lagi.'],
            [$kevin, 'Calculus I', 3, 'Cukup membantu, tapi lokasi ketemunya agak jauh dari kelas saya.'],
            [$salsa, 'Computer Networks', 5, 'Subnetting jadi nggak menakutkan lagi.'],
        ];

        // Riwayat lebih lama (beberapa minggu ke belakang) untuk statistik dan grafik dashboard.
        $reviews = array_merge($reviews, [
            [$fajar, 'Database Systems', 5, 'ERD-nya dibahas sampai tuntas, tugas kelompok jadi lancar.'],
            [$kevin, 'Statistics & Probability', 4, 'Penjelasan uji hipotesis jelas, contohnya pakai data nyata.'],
            [$salsa, 'Web Programming', 5, 'Bantu debug project Laravel sampai jalan. Mantap!'],
            [$nadia, 'Data Structures', 5, null],
            [$rani, 'Linear Algebra', 4, 'Determinan dan matriks invers jadi lebih masuk akal.'],
            [$kevin, 'Calculus I', 2, 'Materinya oke, tapi sesi mulai telat 20 menit dan latihan soalnya kurang.'],
            [$fajar, 'Web Programming', 4, null],
            [$salsa, 'Computer Networks', null, null],
            [$nadia, 'Object Oriented Programming', 5, 'Konsep inheritance dan polymorphism dijelaskan pakai contoh game, seru.'],
            [$rani, 'Discrete Mathematics', 5, 'Induksi matematika akhirnya ngerti juga.'],
            [$kevin, 'Statistics & Probability', 4, 'Ringkasannya membantu buat belajar UAS.'],
            [$fajar, 'Database Systems', 3, 'Cukup membantu, cuma waktunya terasa kurang.'],
            [$salsa, 'Web Programming', 4, 'Diajarin cara deploy juga, bonus ilmu.'],
            [$nadia, 'Algorithm & Programming', null, null],
        ]);

        foreach ($reviews as $i => [$tutor, $subject, $rating, $comment]) {
            $student = $others[($i + 2) % $others->count()];
            $this->completed($student, $tutor, $subject, 1 + ($i % 2), $rating, $comment);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Helper
    |--------------------------------------------------------------------------
    */

    /** Buat booking yang sudah selesai (slot di masa lalu, pembayaran diterima, ulasan kalau $rating diisi). */
    private function completed(User $student, TutorProfile $tutor, string $subject, int $sessions, ?int $rating, ?string $comment, ?string $notes = null): Booking
    {
        $slots = $this->pastSlots($tutor, $sessions);
        $createdAt = $slots->first()->date->copy()->subDays(3)->setTime(20, 15);

        $booking = $this->booking($student, $tutor, $subject, $slots, BookingStatus::Completed, [
            'notes' => $notes,
            'created_at' => $createdAt,
            'payment' => PaymentStatus::Verified,
        ]);

        if ($rating === null) {
            return $booking;
        }

        $booking->review()->create([
            'student_id' => $student->id,
            'tutor_profile_id' => $tutor->id,
            'rating' => $rating,
            'comment' => $comment,
            'created_at' => $booking->completed_at->copy()->addHours(3),
            'updated_at' => $booking->completed_at->copy()->addHours(3),
        ]);

        return $booking;
    }

    /**
     * @param  Collection<int, Schedule>  $slots
     * @param  array<string, mixed>  $extra
     */
    private function booking(User $student, TutorProfile $tutor, string $subjectName, Collection $slots, BookingStatus $status, array $extra = []): Booking
    {
        $subject = Subject::where('name', $subjectName)->firstOrFail();
        /** @var Carbon $createdAt */
        // Booking yang belum dibayar dibuat beberapa jam lalu, supaya batas bayarnya masih berlaku saat demo.
        $createdAt = $extra['created_at']
            ?? ($status === BookingStatus::PendingPayment ? now()->subHours(4)->startOfMinute() : now()->subDays(1)->setTime(19, 30));
        $mode = $extra['mode'] ?? ($tutor->teaching_mode === TeachingMode::Offline ? 'offline' : 'online');
        $count = $slots->count();
        $lastSlotEnd = $slots->last()->endsAt();

        $booking = new Booking([
            'code' => 'BK-'.$createdAt->format('Ymd').'-'.str_pad((string) ++$this->sequence, 4, '0', STR_PAD_LEFT),
            'student_id' => $student->id,
            'tutor_profile_id' => $tutor->id,
            'subject_id' => $subject->id,
            'mode' => $mode,
            'session_count' => $count,
            'price_per_session' => $tutor->price_per_session,
            'total_price' => $count * $tutor->price_per_session,
            'status' => $status,
            'notes' => $extra['notes'] ?? null,
            // Sama seperti aplikasi: 24 jam, tapi paling lambat 1 jam sebelum sesi pertama.
            'payment_due_at' => $createdAt->copy()->addDay()->min($slots->first()->startsAt()->subHour()),
            'cancel_reason' => $extra['cancel_reason'] ?? null,
        ]);

        if (in_array($status, [BookingStatus::Confirmed, BookingStatus::Completed], true)) {
            $booking->confirmed_at = $createdAt->copy()->addHours(5);
            $booking->meeting_link = $mode === 'online' ? 'https://meet.google.com/abc-defg-hij' : null;
            $booking->meeting_location = $mode === 'offline' ? ($extra['meeting_location'] ?? $tutor->location) : null;
        }

        if ($status === BookingStatus::Completed) {
            $booking->completed_at = $lastSlotEnd->copy()->addMinutes(10);
        }

        if ($status === BookingStatus::Cancelled) {
            $booking->cancelled_at = $createdAt->copy()->addHours(2);
            $booking->cancelled_by = $student->id;
        }

        $booking->created_at = $createdAt;
        $booking->updated_at = $booking->completed_at ?? $booking->cancelled_at ?? $booking->confirmed_at ?? $createdAt;
        $booking->save();

        // Slot dikunci untuk booking ini (booking yang dibatalkan melepas slotnya).
        if ($status !== BookingStatus::Cancelled) {
            Schedule::whereKey($slots->pluck('id'))->update(['booking_id' => $booking->id]);
        }

        if (isset($extra['payment'])) {
            $this->payment($booking, $extra['payment'], $createdAt->copy()->addHours(1));
        }

        return $booking;
    }

    private function payment(Booking $booking, PaymentStatus $status, Carbon $at, ?string $note = null): Payment
    {
        $isChecked = $status !== PaymentStatus::Pending;

        $payment = new Payment([
            'booking_id' => $booking->id,
            'amount' => $status === PaymentStatus::Rejected ? $booking->total_price - 50000 : $booking->total_price,
            'method' => $booking->id % 2 ? PaymentMethod::BankTransfer : PaymentMethod::Ewallet,
            'sender_name' => $booking->student->name,
            'proof_path' => self::DEMO_PROOF,
            'status' => $status,
            'admin_note' => $note,
            'verified_by' => $isChecked ? $this->admin->id : null,
            'verified_at' => $isChecked ? $at->copy()->addHours(3) : null,
        ]);
        $payment->created_at = $at;
        $payment->updated_at = $isChecked ? $at->copy()->addHours(3) : $at;
        $payment->save();

        return $payment;
    }

    /** Ambil slot kosong di masa depan milik tutor. */
    private function futureSlots(TutorProfile $tutor, int $count, int $skip = 0): Collection
    {
        return $tutor->schedules()->available()->chronological()->skip($skip)->take($count)->get();
    }

    /** Buat slot di masa lalu (untuk booking yang sudah selesai). */
    private function pastSlots(TutorProfile $tutor, int $count): Collection
    {
        $this->pastCursor[$tutor->id] ??= 1;
        $slots = collect();

        for ($i = 0; $i < $count; $i++) {
            $date = today()->subDays($this->pastCursor[$tutor->id]);
            // Jarak antar sesi 4-7 hari supaya riwayat tersebar beberapa minggu ke belakang.
            $this->pastCursor[$tutor->id] += 4 + ($this->sequence + $i) % 4;
            $start = $date->copy()->setTime(15, 0);

            $slots->push($tutor->schedules()->create([
                'date' => $date->toDateString(),
                'start_time' => $start->format('H:i:s'),
                'end_time' => $start->copy()->addMinutes($tutor->session_duration)->format('H:i:s'),
            ]));
        }

        // Urutkan dari yang paling awal.
        return $slots->sortBy(fn (Schedule $s) => $s->date)->values();
    }

    /** Gambar contoh bukti transfer (jelas ditandai sebagai data demo). */
    private function storeDemoProof(): void
    {
        $svg = <<<'SVG'
<svg xmlns="http://www.w3.org/2000/svg" width="480" height="640" viewBox="0 0 480 640">
  <rect width="480" height="640" fill="#f5f7f6"/>
  <rect x="40" y="40" width="400" height="560" rx="18" fill="#ffffff" stroke="#e2e8e6" stroke-width="2"/>
  <rect x="40" y="40" width="400" height="90" rx="18" fill="#0f766e"/>
  <rect x="40" y="110" width="400" height="20" fill="#0f766e"/>
  <text x="240" y="95" font-family="Arial, sans-serif" font-size="22" font-weight="bold" fill="#ffffff" text-anchor="middle">CONTOH BUKTI TRANSFER</text>
  <text x="240" y="180" font-family="Arial, sans-serif" font-size="16" fill="#5c6c75" text-anchor="middle">Data demo KakTutor - bukan transaksi asli</text>
  <circle cx="240" cy="270" r="44" fill="#e6f3f1"/>
  <path d="M220 270 l14 14 l28 -30" stroke="#0f766e" stroke-width="8" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
  <text x="240" y="360" font-family="Arial, sans-serif" font-size="18" fill="#14232a" text-anchor="middle">Transfer berhasil</text>
  <line x1="80" y1="400" x2="400" y2="400" stroke="#e2e8e6" stroke-width="2" stroke-dasharray="6 6"/>
  <text x="80" y="440" font-family="Arial, sans-serif" font-size="15" fill="#5c6c75">Tujuan</text>
  <text x="400" y="440" font-family="Arial, sans-serif" font-size="15" fill="#14232a" text-anchor="end">Rekening KakTutor</text>
  <text x="80" y="480" font-family="Arial, sans-serif" font-size="15" fill="#5c6c75">Keterangan</text>
  <text x="400" y="480" font-family="Arial, sans-serif" font-size="15" fill="#14232a" text-anchor="end">Pembayaran sesi tutor</text>
  <text x="240" y="560" font-family="Arial, sans-serif" font-size="13" fill="#9aa7ad" text-anchor="middle">Gambar ini hanya untuk keperluan uji coba aplikasi</text>
</svg>
SVG;

        Storage::disk(Payment::PROOF_DISK)->put(self::DEMO_PROOF, $svg);
    }
}
