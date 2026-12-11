<?php

namespace App\Http\Requests\Student;

use App\Enums\PaymentMethod;
use App\Models\Booking;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/**
 * Upload bukti bayar oleh murid. Nominal harus sama persis dengan total tagihan.
 */
class StorePaymentRequest extends FormRequest
{
    public const MAX_PROOF_KB = 2048;

    public function authorize(): bool
    {
        return $this->user()->can('pay', $this->route('booking'));
    }

    protected function prepareForValidation(): void
    {
        // "Rp150.000" / "150,000" -> 150000
        $this->merge([
            'amount' => preg_replace('/\D/', '', (string) $this->input('amount')),
            'sender_name' => trim((string) $this->input('sender_name')),
        ]);
    }

    /**
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'method' => ['required', Rule::enum(PaymentMethod::class)],
            'sender_name' => ['required', 'string', 'min:2', 'max:100'],
            'amount' => ['required', 'integer', 'min:1'],
            'proof' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:'.self::MAX_PROOF_KB],
        ];
    }

    /**
     * @return array<int, callable>
     */
    public function after(): array
    {
        return [
            function (Validator $validator) {
                /** @var Booking $booking */
                $booking = $this->route('booking');

                if (! $validator->errors()->has('amount') && (int) $this->input('amount') !== $booking->total_price) {
                    $validator->errors()->add('amount', __('payments.validation.amount_mismatch', ['total' => rupiah($booking->total_price)]));
                }
            },
        ];
    }

    public function attributes(): array
    {
        return [
            'method' => strtolower(__('payments.upload.method')),
            'sender_name' => strtolower(__('payments.upload.sender_name')),
            'amount' => strtolower(__('payments.upload.amount')),
            'proof' => strtolower(__('payments.upload.proof')),
        ];
    }
}
