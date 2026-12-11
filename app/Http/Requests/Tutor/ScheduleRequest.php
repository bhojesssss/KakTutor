<?php

namespace App\Http\Requests\Tutor;

use App\Models\Schedule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Validator;

/**
 * Validasi tambah & ubah slot jadwal tutor.
 * Selain format, dicek juga: minimal 1 jam dari sekarang, selesai sebelum tengah malam,
 * dan tidak bertabrakan dengan slot lain milik tutor yang sama.
 */
class ScheduleRequest extends FormRequest
{
    public const MAX_DAYS_AHEAD = 60;

    public const MAX_WEEKS = 8;

    public const MIN_LEAD_MINUTES = 60;

    public const TIME_REGEX = '/^([01]\d|2[0-3]):(00|15|30|45)$/';

    public function authorize(): bool
    {
        return $this->user()?->tutorProfile?->isApproved() ?? false;
    }

    protected function prepareForValidation(): void
    {
        // Sebagian browser mengirim "14:00:00"; cukup ambil jam & menit.
        $time = (string) $this->input('start_time');
        if (preg_match('/^\d{2}:\d{2}:\d{2}$/', $time)) {
            $this->merge(['start_time' => substr($time, 0, 5)]);
        }
    }

    /**
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today', 'before_or_equal:'.self::maxDate()->toDateString()],
            'start_time' => ['required', 'regex:'.self::TIME_REGEX],
            'weeks' => ['nullable', 'integer', 'between:1,'.self::MAX_WEEKS],
        ];
    }

    /**
     * Pengecekan yang butuh gabungan beberapa field.
     *
     * @return array<int, callable>
     */
    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($validator->errors()->any()) {
                    return;
                }

                $duration = $this->duration();
                $start = $this->startsAt();
                $end = $start->copy()->addMinutes($duration);

                if ($start->lt(now()->addMinutes(self::MIN_LEAD_MINUTES))) {
                    $validator->errors()->add('start_time', __('schedules.validation.too_soon'));

                    return;
                }

                if (! $end->isSameDay($start)) {
                    $validator->errors()->add('start_time', __('schedules.validation.past_midnight', ['duration' => duration_label($duration)]));

                    return;
                }

                $clash = Schedule::overlapping($this->user()->tutorProfile->id, $start->toDateString(), $start->format('H:i:s'), $end->format('H:i:s'))
                    ->when($this->route('schedule'), fn ($q, Schedule $current) => $q->whereKeyNot($current->id))
                    ->first();

                if ($clash) {
                    $validator->errors()->add('start_time', __('schedules.validation.overlap', ['time' => $clash->timeRange()]));
                }
            },
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        $range = __('schedules.validation.date_range', ['max' => self::maxDate()->translatedFormat('d M Y')]);

        return [
            'start_time.regex' => __('schedules.validation.time_format'),
            'date.after_or_equal' => $range,
            'date.before_or_equal' => $range,
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'date' => strtolower(__('schedules.fields.date')),
            'start_time' => strtolower(__('schedules.fields.start_time')),
            'weeks' => strtolower(__('schedules.fields.weeks')),
        ];
    }

    public static function maxDate(): Carbon
    {
        return today()->addDays(self::MAX_DAYS_AHEAD);
    }

    /** Durasi sesi (menit) diambil dari profil tutor. */
    public function duration(): int
    {
        return $this->user()->tutorProfile->session_duration;
    }

    public function startsAt(): Carbon
    {
        return Carbon::createFromFormat('Y-m-d H:i', $this->input('date').' '.$this->input('start_time'))->startOfMinute();
    }

    /**
     * Jam mulai & selesai dalam format database.
     *
     * @return array{0: string, 1: string}
     */
    public function slotTimes(): array
    {
        $start = $this->startsAt();

        return [$start->format('H:i:s'), $start->copy()->addMinutes($this->duration())->format('H:i:s')];
    }

    public function weeks(): int
    {
        return (int) ($this->validated('weeks') ?? 1);
    }
}
