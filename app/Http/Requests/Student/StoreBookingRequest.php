<?php

namespace App\Http\Requests\Student;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Schedule;
use App\Models\TutorProfile;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Collection;
use Illuminate\Validation\Validator;

/**
 * Validasi booking oleh murid.
 *
 * Di sini dicek format & aturan bisnis (slot milik tutor, belum lewat, tidak bentrok
 * dengan sesi murid lain). Pengecekan "slot masih kosong" diulang lagi di dalam
 * transaksi + lockForUpdate pada controller, karena di antara validasi dan simpan
 * bisa saja ada murid lain yang lebih dulu membooking slot yang sama.
 */
class StoreBookingRequest extends FormRequest
{
    private ?TutorProfile $tutor = null;

    private ?Collection $slots = null;

    public function authorize(): bool
    {
        return $this->user()?->isStudent() ?? false;
    }

    /**
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'tutor_profile_id' => ['required', 'integer'],
            'subject_id' => ['required', 'integer'],
            'mode' => ['required', 'in:online,offline'],
            'schedules' => ['required', 'array', 'min:1', 'max:'.Booking::MAX_SESSIONS],
            'schedules.*' => ['integer', 'distinct'],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * @return array<int, callable>
     */
    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($validator->errors()->has('tutor_profile_id')) {
                    return;
                }

                $tutor = $this->tutor();
                if (! $tutor) {
                    $validator->errors()->add('tutor_profile_id', __('bookings.validation.tutor_unavailable'));

                    return;
                }

                if (! $validator->errors()->has('subject_id')
                    && ! $tutor->subjects()->active()->whereKey($this->integer('subject_id'))->exists()) {
                    $validator->errors()->add('subject_id', __('bookings.validation.subject_invalid'));
                }

                if (! $validator->errors()->has('mode') && ! $tutor->teaching_mode->supports($this->input('mode'))) {
                    $validator->errors()->add('mode', __('bookings.validation.mode_invalid'));
                }

                if ($validator->errors()->has('schedules') || $validator->errors()->has('schedules.*')) {
                    return;
                }

                $this->validateSlots($validator);
            },
        ];
    }

    private function validateSlots(Validator $validator): void
    {
        $ids = $this->scheduleIds();
        $slots = $this->slots();

        // Slot harus ada dan milik tutor yang sama.
        if ($slots->count() !== count($ids)) {
            $validator->errors()->add('schedules', __('bookings.validation.slots_invalid'));

            return;
        }

        $minStart = now()->addHours(Booking::MIN_LEAD_HOURS);
        foreach ($slots as $slot) {
            if ($slot->startsAt()->lt($minStart)) {
                $validator->errors()->add('schedules', __('bookings.validation.slots_too_soon', [
                    'slot' => self::slotLabel($slot),
                    'hours' => Booking::MIN_LEAD_HOURS,
                ]));

                return;
            }
        }

        // Murid tidak boleh punya dua sesi di jam yang sama (misal dengan tutor lain).
        foreach ($slots as $slot) {
            $clash = Schedule::query()
                ->whereHas('booking', fn ($q) => $q->where('student_id', $this->user()->id)
                    ->whereIn('status', BookingStatus::active()))
                ->whereDate('date', $slot->date)
                ->where('start_time', '<', $slot->end_time)
                ->where('end_time', '>', $slot->start_time)
                ->exists();

            if ($clash) {
                $validator->errors()->add('schedules', __('bookings.validation.student_clash', ['slot' => self::slotLabel($slot)]));

                return;
            }
        }
    }

    public function messages(): array
    {
        return [
            'schedules.required' => __('bookings.validation.slots_required'),
            'schedules.min' => __('bookings.validation.slots_required'),
            'schedules.max' => __('bookings.validation.slots_max', ['max' => Booking::MAX_SESSIONS]),
            'schedules.*.integer' => __('bookings.validation.slots_invalid'),
            'schedules.*.distinct' => __('bookings.validation.slots_invalid'),
            'mode.in' => __('bookings.validation.mode_invalid'),
        ];
    }

    public function attributes(): array
    {
        return [
            'subject_id' => strtolower(__('browse.booking.subject')),
            'mode' => strtolower(__('browse.booking.mode')),
            'notes' => strtolower(__('browse.booking.notes')),
        ];
    }

    /*
    | Helper untuk controller
    */

    /** Tutor yang dibooking (hanya yang sudah diverifikasi). */
    public function tutor(): ?TutorProfile
    {
        return $this->tutor ??= TutorProfile::approved()->find($this->integer('tutor_profile_id'));
    }

    /** @return array<int, int> */
    public function scheduleIds(): array
    {
        return collect($this->input('schedules', []))->map(fn ($id) => (int) $id)->unique()->values()->all();
    }

    /** Slot yang dipilih (milik tutor ini), urut kronologis. Belum dikunci. */
    public function slots(): Collection
    {
        return $this->slots ??= Schedule::query()
            ->whereKey($this->scheduleIds())
            ->where('tutor_profile_id', $this->tutor()?->id)
            ->chronological()
            ->get();
    }

    /** Contoh: "Sab, 12 Des 13:00–14:00". */
    public static function slotLabel(Schedule $slot): string
    {
        return $slot->date->translatedFormat('D, d M').' '.$slot->timeRange();
    }
}
