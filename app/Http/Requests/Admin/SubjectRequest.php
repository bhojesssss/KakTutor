<?php

namespace App\Http\Requests\Admin;

use App\Models\Subject;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validasi tambah & ubah mata kuliah (admin).
 */
class SubjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => preg_replace('/\s+/', ' ', trim((string) $this->input('name'))),
            'description' => $this->filled('description') ? trim((string) $this->input('description')) : null,
            'is_active' => $this->boolean('is_active'),
        ]);
    }

    /**
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        /** @var Subject|null $subject */
        $subject = $this->route('subject');

        return [
            'name' => ['required', 'string', 'min:2', 'max:100', Rule::unique('subjects', 'name')->ignore($subject?->id)],
            'description' => ['nullable', 'string', 'max:500'],
            'icon' => ['required', Rule::in(Subject::ICONS)],
            'is_active' => ['boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => strtolower(__('subjects.fields.name')),
            'description' => strtolower(__('subjects.fields.description')),
            'icon' => strtolower(__('subjects.fields.icon')),
        ];
    }
}
