<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Pembatalan booking (oleh murid atau admin) wajib menyertakan alasan.
 */
class CancelBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('cancel', $this->route('booking'));
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['cancel_reason' => trim((string) $this->input('cancel_reason'))]);
    }

    /**
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'cancel_reason' => ['required', 'string', 'min:5', 'max:255'],
        ];
    }

    public function attributes(): array
    {
        return ['cancel_reason' => strtolower(__('bookings.cancel.reason'))];
    }
}
