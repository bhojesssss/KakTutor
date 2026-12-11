<?php

namespace App\Models;

use App\Enums\BookingStatus;
use App\Enums\TeachingMode;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\DB;

class Booking extends Model
{
    use HasFactory;

    /** Batas sesi per booking. */
    public const MAX_SESSIONS = 8;

    /** Slot paling lambat dibooking sekian jam sebelum mulai. */
    public const MIN_LEAD_HOURS = 2;

    /** Batas waktu pembayaran setelah booking dibuat. */
    public const PAYMENT_WINDOW_HOURS = 24;

    protected $fillable = [
        'code',
        'student_id',
        'tutor_profile_id',
        'subject_id',
        'mode',
        'session_count',
        'price_per_session',
        'total_price',
        'status',
        'notes',
        'meeting_link',
        'meeting_location',
        'cancel_reason',
        'cancelled_by',
        'payment_due_at',
        'confirmed_at',
        'completed_at',
        'cancelled_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => BookingStatus::class,
            'mode' => TeachingMode::class,
            'session_count' => 'integer',
            'price_per_session' => 'integer',
            'total_price' => 'integer',
            'payment_due_at' => 'datetime',
            'confirmed_at' => 'datetime',
            'completed_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    /**
     * Kode booking dibuat otomatis, contoh: BK-20261211-0007.
     */
    protected static function booted(): void
    {
        static::creating(function (Booking $booking) {
            if (blank($booking->code)) {
                $booking->code = static::generateCode();
            }
        });
    }

    public static function generateCode(): string
    {
        $prefix = 'BK-'.now()->format('Ymd').'-';
        // lockForUpdate: kalau dipanggil di dalam transaksi, dua booking bersamaan tidak dapat kode yang sama.
        $last = static::where('code', 'like', $prefix.'%')->orderByDesc('code')->lockForUpdate()->value('code');
        $next = $last ? ((int) substr($last, -4)) + 1 : 1;

        return $prefix.str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }

    /*
    | Relasi
    */

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function tutorProfile(): BelongsTo
    {
        return $this->belongsTo(TutorProfile::class);
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class)->orderBy('date')->orderBy('start_time');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class)->latest();
    }

    public function latestPayment(): HasOne
    {
        return $this->hasOne(Payment::class)->latestOfMany();
    }

    /** User yang membatalkan (murid/admin). Kosong = dibatalkan otomatis oleh sistem. */
    public function canceller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cancelled_by');
    }

    public function review(): HasOne
    {
        return $this->hasOne(Review::class);
    }

    /*
    | Scope
    */

    public function scopeStatus(Builder $query, BookingStatus ...$statuses): Builder
    {
        return $query->whereIn('status', $statuses);
    }

    /*
    | Helper
    */

    public function isStatus(BookingStatus ...$statuses): bool
    {
        return in_array($this->status, $statuses, true);
    }

    /** Dibatalkan otomatis oleh sistem karena tidak dibayar sampai batas waktu. */
    public function isExpired(): bool
    {
        return $this->status === BookingStatus::Cancelled && $this->cancelled_by === null;
    }

    /** Waktu selesai sesi terakhir (butuh relasi schedules). */
    public function lastSessionEndsAt(): ?\Illuminate\Support\Carbon
    {
        return $this->schedules->last()?->endsAt();
    }

    /** Tutor boleh menandai selesai kalau booking terkonfirmasi & sesi terakhir sudah lewat. */
    public function canBeCompleted(): bool
    {
        return $this->status === BookingStatus::Confirmed
            && ($this->lastSessionEndsAt()?->isPast() ?? false);
    }

    /** Murid boleh mengulas booking yang sudah selesai dan belum pernah diulas. */
    public function canBeReviewed(): bool
    {
        return $this->status === BookingStatus::Completed && ! $this->review;
    }

    /** Booking selesai yang belum diberi ulasan. */
    public function scopeAwaitingReview(Builder $query): void
    {
        $query->where('status', BookingStatus::Completed)->whereDoesntHave('review');
    }

    /**
     * Batalkan booking dan lepas semua slotnya. Panggil di dalam transaksi
     * setelah baris booking dikunci (lockForUpdate).
     */
    public function cancel(?User $by, ?string $reason): void
    {
        $this->update([
            'status' => BookingStatus::Cancelled,
            'cancelled_at' => now(),
            'cancelled_by' => $by?->id,
            'cancel_reason' => $reason,
        ]);

        Schedule::where('booking_id', $this->id)->update(['booking_id' => null]);
    }

    /** Batas bayar: 24 jam, tapi paling lambat 1 jam sebelum sesi pertama (minimal 1 jam dari sekarang). */
    public static function paymentDeadline(\Illuminate\Support\Carbon $firstSessionStart): \Illuminate\Support\Carbon
    {
        return now()->addHours(self::PAYMENT_WINDOW_HOURS)
            ->min($firstSessionStart->copy()->subHour())
            ->max(now()->addHour());
    }

    /**
     * Batalkan booking yang belum dibayar sampai lewat batas waktu, lalu lepas slotnya
     * supaya bisa dibooking murid lain. Dipanggil oleh scheduler (bookings:expire)
     * dan middleware ExpireOverdueBookings.
     *
     * @return int jumlah booking yang dibatalkan
     */
    public static function expireOverdue(): int
    {
        $ids = static::where('status', BookingStatus::PendingPayment)
            ->where('payment_due_at', '<', now())
            ->pluck('id');

        if ($ids->isEmpty()) {
            return 0;
        }

        return DB::transaction(function () use ($ids) {
            // Dicek ulang di bawah lock: bisa saja murid baru saja mengunggah bukti bayar.
            $bookings = static::whereKey($ids)
                ->where('status', BookingStatus::PendingPayment)
                ->lockForUpdate()
                ->get();

            foreach ($bookings as $booking) {
                $booking->cancel(null, null);
            }

            return $bookings->count();
        });
    }
}
