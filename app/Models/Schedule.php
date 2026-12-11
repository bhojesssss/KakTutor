<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class Schedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'tutor_profile_id',
        'date',
        'start_time',
        'end_time',
        'booking_id',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
        ];
    }

    /*
    | Relasi
    */

    public function tutorProfile(): BelongsTo
    {
        return $this->belongsTo(TutorProfile::class);
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    /*
    | Scope
    */

    /** Slot yang waktu mulainya belum lewat. */
    public function scopeUpcoming(Builder $query): Builder
    {
        $now = now();

        return $query->where(function (Builder $q) use ($now) {
            $q->whereDate('date', '>', $now->toDateString())
                ->orWhere(function (Builder $q) use ($now) {
                    $q->whereDate('date', $now->toDateString())
                        ->where('start_time', '>', $now->format('H:i:s'));
                });
        });
    }

    /** Slot yang waktu mulainya sudah lewat. */
    public function scopePast(Builder $query): Builder
    {
        $now = now();

        return $query->where(function (Builder $q) use ($now) {
            $q->whereDate('date', '<', $now->toDateString())
                ->orWhere(function (Builder $q) use ($now) {
                    $q->whereDate('date', $now->toDateString())
                        ->where('start_time', '<=', $now->format('H:i:s'));
                });
        });
    }

    /** Slot yang belum dibooking dan waktunya belum lewat. */
    public function scopeAvailable(Builder $query): Builder
    {
        return $query->whereNull('booking_id')->upcoming();
    }

    /** Slot lain milik tutor yang sama yang waktunya bertabrakan dengan rentang jam ini. */
    public function scopeOverlapping(Builder $query, int $tutorProfileId, string $date, string $start, string $end): Builder
    {
        return $query->where('tutor_profile_id', $tutorProfileId)
            ->whereDate('date', $date)
            ->where('start_time', '<', $end)
            ->where('end_time', '>', $start);
    }

    public function scopeChronological(Builder $query): Builder
    {
        return $query->orderBy('date')->orderBy('start_time');
    }

    /*
    | Helper
    */

    public function isBooked(): bool
    {
        return $this->booking_id !== null;
    }

    /** Waktu mulai lengkap (tanggal + jam). */
    public function startsAt(): Carbon
    {
        return $this->date->copy()->setTimeFromTimeString($this->start_time);
    }

    public function endsAt(): Carbon
    {
        return $this->date->copy()->setTimeFromTimeString($this->end_time);
    }

    public function isPast(): bool
    {
        return $this->startsAt()->isPast();
    }

    /** Contoh: "14:00–15:30". */
    public function timeRange(): string
    {
        return substr($this->start_time, 0, 5).'–'.substr($this->end_time, 0, 5);
    }
}
