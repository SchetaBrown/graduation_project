<?php

namespace App\Http\Requests\Update\Olympiad;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOlympiadDirectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Название направления обязательно.',
            'name.unique' => 'Направление с таким названием уже существует.',
            'slug.required' => 'Слаг обязателен.',
            'slug.alpha_dash' => 'Слаг может содержать только латинские буквы, цифры, дефисы и подчёркивания.',
            'slug.unique' => 'Этот слаг уже занят другим направлением.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => trim($this->name),
            'slug' => trim(strtolower($this->slug)),
        ]);
    }
}
