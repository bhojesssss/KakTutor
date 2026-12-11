<?php

namespace App\Models;

use App\Enums\TeachingMode;
use App\Enums\TutorStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TutorProfile extends Model
{
    use HasFactory;

    /** Durasi sesi yang boleh dipilih tutor (menit). */
    public const DURATIONS = [60, 90, 120];

    protected $fillable = [
        'user_id',
        'headline',
        'bio',
        'education',
        'price_per_session',
        'session_duration',
        'teaching_mode',
        'location',
        'status',
        'rejection_reason',
        'approved_at',
    ];

    protected function casts(): array
    {
        return [
            'price_per_session' => 'integer',
            'session_duration' => 'integer',
            'teaching_mode' => TeachingMode::class,
            'status' => TutorStatus::class,
            'approved_at' => 'datetime',
        ];
    }

    /*
    | Relasi
    */

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function subjects(): BelongsToMany
    {
        return $this->belongsToMany(Subject::class);
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /*
    | Scope
    */

    /** Hanya tutor yang sudah diverifikasi admin. */
    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('status', TutorStatus::Approved);
    }

    /**
     * Tutor yang tampil di pencarian: sudah diverifikasi dan masih punya minimal satu mata kuliah aktif.
     * (Kalau admin menonaktifkan semua mata kuliahnya, tutor tidak bisa dibooking sampai memilih yang lain.)
     */
    public function scopeListed(Builder $query): Builder
    {
        return $query->approved()->whereHas('subjects', fn (Builder $q) => $q->active());
    }

    public function hasActiveSubjects(): bool
    {
        return $this->subjects()->active()->exists();
    }

    /**
     * Jumlah ulasan per bintang, mis. [5 => 8, 4 => 3, 3 => 0, 2 => 1, 1 => 0].
     *
     * @return array<int, int>
     */
    public function ratingDistribution(): array
    {
        $counts = $this->reviews()->selectRaw('rating, count(*) as total')->groupBy('rating')->pluck('total', 'rating');

        return collect(range(5, 1))->mapWithKeys(fn (int $stars) => [$stars => (int) ($counts[$stars] ?? 0)])->all();
    }

    /** Tambahkan kolom reviews_avg_rating & reviews_count ke hasil query. */
    public function scopeWithRating(Builder $query): Builder
    {
        return $query->withAvg('reviews', 'rating')->withCount('reviews');
    }

    /*
    | Helper
    */

    public function isApproved(): bool
    {
        return $this->status === TutorStatus::Approved;
    }

    public function isPending(): bool
    {
        return $this->status === TutorStatus::Pending;
    }
}
