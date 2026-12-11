<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Subject extends Model
{
    use HasFactory;

    /** Pilihan ikon (Bootstrap Icons) yang boleh dipakai untuk mata kuliah. */
    public const ICONS = [
        'calculator', 'infinity', 'diagram-3', 'bar-chart-line', 'code-slash', 'braces',
        'boxes', 'database', 'globe2', 'hdd-network', 'cpu', 'shield-lock',
        'graph-up', 'cash-stack', 'briefcase', 'palette', 'translate', 'journal-text',
    ];

    protected $fillable = [
        'name',
        'slug',
        'description',
        'icon',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /**
     * Slug dibuat otomatis dari nama setiap kali nama berubah.
     */
    protected static function booted(): void
    {
        static::saving(function (Subject $subject) {
            if ($subject->isDirty('name') || blank($subject->slug)) {
                $subject->slug = static::uniqueSlug($subject->name, $subject->id);
            }
        });
    }

    public static function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'mata-kuliah';
        $slug = $base;
        $i = 2;

        while (static::where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }

    /*
    | Relasi
    */

    public function tutorProfiles(): BelongsToMany
    {
        return $this->belongsToMany(TutorProfile::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /*
    | Scope
    */

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
