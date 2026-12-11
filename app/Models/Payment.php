<?php

namespace App\Models;

use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    /** Bukti bayar disimpan di disk privat (storage/app/private), bukan di folder public. */
    public const PROOF_DISK = 'local';

    protected $fillable = [
        'booking_id',
        'amount',
        'method',
        'sender_name',
        'proof_path',
        'status',
        'admin_note',
        'verified_by',
        'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'method' => PaymentMethod::class,
            'status' => PaymentStatus::class,
            'verified_at' => 'datetime',
        ];
    }

    /** Bukti bayar berupa PDF (bukan gambar), ditampilkan sebagai tautan. */
    public function isPdf(): bool
    {
        return str_ends_with(strtolower($this->proof_path), '.pdf');
    }

    /** Jumlah yang ditransfer sama dengan total tagihan booking. */
    public function matchesBill(): bool
    {
        return $this->amount === $this->booking->total_price;
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
