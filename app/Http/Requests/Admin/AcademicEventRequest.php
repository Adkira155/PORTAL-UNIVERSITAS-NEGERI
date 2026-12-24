<?php

namespace App\Http\Requests\Admin;

use App\Models\AcademicEvent;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AcademicEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
            'location' => ['nullable', 'string', 'max:200'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_image' => ['nullable', 'boolean'],
            'academic_year' => [
                'required',
                'string',
                'regex:/^\d{4}\/\d{4}$/',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if (! is_string($value) || ! preg_match('/^(\d{4})\/(\d{4})$/', $value, $matches)) {
                        return;
                    }

                    if ((int) $matches[2] !== (int) $matches[1] + 1) {
                        $fail('Tahun kedua pada tahun akademik harus satu tahun setelah tahun pertama.');
                    }
                },
            ],
            'semester' => ['required', Rule::in(array_keys(AcademicEvent::SEMESTERS))],
            'category' => ['required', Rule::in(array_keys(AcademicEvent::CATEGORIES))],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'is_published' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul wajib diisi.',
            'academic_year.regex' => 'Tahun akademik harus berformat YYYY/YYYY, contoh 2026/2027.',
            'semester.in' => 'Semester yang dipilih tidak valid.',
            'category.in' => 'Kategori yang dipilih tidak valid.',
            'end_date.after_or_equal' => 'Tanggal selesai harus sama dengan atau setelah tanggal mulai.',
        ];
    }
}
