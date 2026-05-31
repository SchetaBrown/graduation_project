<?php

namespace App\Http\Requests\Update\Education;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEducationDirectionRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Название направления обязательно.',
            'name.unique' => 'Направление с таким названием уже существует.',
            'code.required' => 'Код направления обязателен.',
            'code.unique' => 'Направление с таким кодом уже существует.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => trim($this->name),
            'code' => trim(strtoupper($this->code)),
        ]);
    }
}
