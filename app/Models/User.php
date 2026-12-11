<?php

namespace App\Models;

use App\Enums\UserRole;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'avatar',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relasi
    |--------------------------------------------------------------------------
    */

    /** Profil tutor (hanya untuk user dengan role tutor). */
    public function tutorProfile(): HasOne
    {
        return $this->hasOne(TutorProfile::class);
    }

    /** Booking yang dibuat user ini sebagai murid. */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'student_id');
    }

    /** Ulasan yang ditulis user ini sebagai murid. */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'student_id');
    }

    /**
     * Apakah user ini sudah punya riwayat booking (sebagai murid atau tutor).
     * Dipakai untuk mencegah hapus akun / ganti role yang merusak data transaksi.
     */
    public function hasBookingHistory(): bool
    {
        if ($this->bookings()->exists()) {
            return true;
        }

        return $this->tutorProfile !== null && $this->tutorProfile->bookings()->exists();
    }

    /*
    |--------------------------------------------------------------------------
    | Helper role
    |--------------------------------------------------------------------------
    */

    public function hasRole(UserRole|string ...$roles): bool
    {
        foreach ($roles as $role) {
            $value = $role instanceof UserRole ? $role->value : $role;

            if ($this->role->value === $value) {
                return true;
            }
        }

        return false;
    }

    public function isAdmin(): bool
    {
        return $this->role === UserRole::Admin;
    }

    public function isTutor(): bool
    {
        return $this->role === UserRole::Tutor;
    }

    public function isStudent(): bool
    {
        return $this->role === UserRole::Student;
    }

    /*
    |--------------------------------------------------------------------------
    | Accessor
    |--------------------------------------------------------------------------
    */

    /**
     * URL foto profil, atau null kalau belum upload.
     * Pakai asset() (ikut host yang sedang dibuka), bukan APP_URL, supaya foto tetap
     * tampil saat aplikasi dibuka dari HP lewat alamat IP laptop (mis. waktu uji coba).
     */
    protected function avatarUrl(): Attribute
    {
        return Attribute::get(fn () => $this->avatar ? asset('storage/'.$this->avatar) : null);
    }

    /**
     * Inisial nama (maks. 2 huruf) untuk avatar default.
     */
    protected function initials(): Attribute
    {
        return Attribute::get(function () {
            $words = preg_split('/\s+/', trim($this->name));

            return Str::upper(collect($words)->take(2)->map(fn ($w) => Str::substr($w, 0, 1))->join(''));
        });
    }
}
