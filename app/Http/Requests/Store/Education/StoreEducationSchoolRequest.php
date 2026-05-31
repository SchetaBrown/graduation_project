<?php

namespace App\Http\Requests\Store\Education;

use Illuminate\Foundation\Http\FormRequest;

class StoreEducationSchoolRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:255'],
            'short_name' => ['required', 'string', 'max:100'],
            'director_full_name' => ['nullable', 'string', 'max:255'],
            'inn' => ['required', 'string', 'size:10', 'unique:education_schools,inn'],
            'address' => ['required', 'string', 'max:500'],
            'email' => ['nullable', 'email', 'max:255', 'unique:education_schools,email'],
            'phone' => ['nullable', 'string', 'regex:/^\+7\s?\(\d{3}\)\s?\d{3}-\d{2}-\d{2}$/', 'unique:education_schools,phone'],

            'direction_ids' => ['nullable', 'array'],
            'direction_ids.*' => ['integer', 'exists:education_directions,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'full_name.required' => 'Полное наименование обязательно.',
            'short_name.required' => 'Краткое наименование обязательно.',
            'inn.required' => 'ИНН обязателен.',
            'inn.size' => 'ИНН должен содержать ровно 10 цифр.',
            'inn.unique' => 'Учреждение с таким ИНН уже существует.',
            'email.email' => 'Некорректный формат email.',
            'email.unique' => 'Этот email уже привязан к другому учреждению.',
            'phone.regex' => 'Телефон должен быть в формате: +7 (999) 123-45-67',
            'phone.unique' => 'Этот телефон уже привязан к другому учреждению.',
            'direction_ids.*.exists' => 'Одно или несколько выбранных направлений не найдены.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'full_name' => trim($this->full_name),
            'short_name' => trim($this->short_name),
            'inn' => preg_replace('/\D/', '', $this->inn),
        ]);
    }
}
