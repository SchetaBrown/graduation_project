<?php

namespace App\Http\Requests\Update\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class UpdateUserPasswordRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'current_password' => ['required', 'current_password'],
            'password' => [
                'required',
                'confirmed',
                Password::min(8)->letters()->mixedCase()->numbers()
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'current_password.current_password' => 'Текущий пароль указан неверно.',
            'password.confirmed' => 'Новый пароль и подтверждение не совпадают.',
            'password.min' => 'Пароль должен содержать минимум 8 символов.',
        ];
    }
}
