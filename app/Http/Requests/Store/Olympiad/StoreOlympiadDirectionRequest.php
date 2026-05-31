<?php

namespace App\Http\Requests\Store\Olympiad;

use Illuminate\Foundation\Http\FormRequest;

class StoreOlympiadDirectionRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', 'unique:olympiad_directions,name'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Название направления обязательно.',
            'name.unique' => 'Направление с таким названием уже существует.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => trim($this->name),
        ]);
    }
}
