<?php

namespace App\Http\Requests\Tutor;

use App\Models\Booking;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Tutor mengisi link meeting (sesi online) atau lokasi (sesi tatap muka).
 */
class MeetingInfoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('manage', $this->route('booking'));
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'meeting_link' => trim((string) $this->input('meeting_link')) ?: null,
            'meeting_location' => trim((string) $this->input('meeting_location')) ?: null,
        ]);
    }

    /**
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        /** @var Booking $booking */
        $booking = $this->route('booking');

        return $booking->mode->value === 'online'
            ? ['meeting_link' => ['required', 'url:https', 'max:255']]
            : ['meeting_location' => ['required', 'string', 'min:5', 'max:120']];
    }

    public function messages(): array
    {
        return [
            'meeting_link.required' => __('bookings.validation.meeting_link_required'),
            'meeting_link.url' => __('bookings.validation.meeting_link_url'),
            'meeting_location.required' => __('bookings.validation.location_required'),
        ];
    }

    public function attributes(): array
    {
        return [
            'meeting_link' => strtolower(__('bookings.show.meeting_link')),
            'meeting_location' => strtolower(__('bookings.show.location')),
        ];
    }
}
