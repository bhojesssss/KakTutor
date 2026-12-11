<?php

namespace App\Http\Requests\Tutor;

use App\Enums\TeachingMode;
use App\Models\TutorProfile;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validasi isi profil tutor (dipakai untuk mengisi pertama kali maupun mengubah).
 */
class TutorProfileRequest extends FormRequest
{
    public const PRICE_MIN = 15000;

    public const PRICE_MAX = 500000;

    public function authorize(): bool
    {
        return $this->user()?->isTutor() ?? false;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'headline' => trim((string) $this->input('headline')),
            'education' => trim((string) $this->input('education')),
            'bio' => trim(str_replace("\r\n", "\n", (string) $this->input('bio'))),
            // Terima juga input seperti "75.000" atau "75,000".
            'price_per_session' => preg_replace('/[^0-9]/', '', (string) $this->input('price_per_session')),
            'location' => $this->filled('location') ? trim((string) $this->input('location')) : null,
            'subjects' => array_values(array_unique((array) $this->input('subjects', []))),
        ]);
    }

    /**
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'headline' => ['required', 'string', 'min:10', 'max:120'],
            'education' => ['required', 'string', 'min:3', 'max:120'],
            'bio' => ['required', 'string', 'min:50', 'max:2000'],
            'subjects' => ['required', 'array', 'min:1', 'max:5'],
            'subjects.*' => ['integer', Rule::exists('subjects', 'id')->where('is_active', true)],
            'price_per_session' => ['required', 'integer', 'min:'.self::PRICE_MIN, 'max:'.self::PRICE_MAX, 'multiple_of:1000'],
            'session_duration' => ['required', 'integer', Rule::in(TutorProfile::DURATIONS)],
            'teaching_mode' => ['required', Rule::enum(TeachingMode::class)],
            'location' => [
                Rule::requiredIf(fn () => in_array($this->input('teaching_mode'), [TeachingMode::Offline->value, TeachingMode::Both->value], true)),
                'nullable', 'string', 'max:120',
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'subjects.required' => __('tutor_profile.validation.subjects_required'),
            'subjects.min' => __('tutor_profile.validation.subjects_required'),
            'subjects.max' => __('tutor_profile.validation.subjects_max'),
            'subjects.*.exists' => __('tutor_profile.validation.subjects_invalid'),
            'subjects.*.integer' => __('tutor_profile.validation.subjects_invalid'),
            'price_per_session.multiple_of' => __('tutor_profile.validation.price_multiple'),
            'location.required' => __('tutor_profile.validation.location_required'),
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'headline' => strtolower(__('tutor_profile.fields.headline')),
            'education' => strtolower(__('tutor_profile.fields.education')),
            'bio' => strtolower(__('tutor_profile.fields.bio')),
            'price_per_session' => strtolower(__('tutor_profile.fields.price')),
            'session_duration' => strtolower(__('tutor_profile.fields.duration')),
            'teaching_mode' => strtolower(__('tutor_profile.fields.teaching_mode')),
            'location' => strtolower(__('tutor_profile.fields.location')),
        ];
    }

    /** Data profil (tanpa daftar mata kuliah) yang siap disimpan. */
    public function profileData(): array
    {
        $data = $this->safe()->except('subjects');

        // Mode online tidak butuh lokasi.
        if ($data['teaching_mode'] === TeachingMode::Online->value) {
            $data['location'] = null;
        }

        return $data;
    }
}
