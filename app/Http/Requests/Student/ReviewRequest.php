<?php

namespace App\Http\Requests\Student;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Tulis / ubah ulasan. Rating 1-5 wajib; komentar wajib kalau rating 1-2
 * supaya tutor tahu apa yang perlu diperbaiki.
 */
class ReviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        $review = $this->route('review');

        return $review
            ? $this->user()->can('update', $review)
            : $this->user()->can('review', $this->route('booking'));
    }

    protected function prepareForValidation(): void
    {
        $comment = trim((string) $this->input('comment'));

        $this->merge(['comment' => $comment === '' ? null : $comment]);
    }

    /**
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => [
                Rule::requiredIf(fn () => in_array((int) $this->input('rating'), [1, 2], true)),
                'nullable',
                'string',
                'max:1000',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'comment.required' => __('reviews.validation.comment_required'),
        ];
    }

    public function attributes(): array
    {
        return [
            'rating' => strtolower(__('reviews.form.rating')),
            'comment' => strtolower(__('reviews.yours')),
        ];
    }
}
