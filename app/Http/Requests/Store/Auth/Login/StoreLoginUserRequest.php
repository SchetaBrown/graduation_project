<?php

namespace App\Http\Requests\Store\Auth\Login;

use Illuminate\Foundation\Http\FormRequest;

class StoreLoginUserRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email:rfc,dns'],
            'password' => ['required', 'string', 'min:6', 'max:20'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.required' => 'Введите email',
            'email.email' => 'Некорректный формат email',
            'password.required' => 'Введите пароль',
        ];
    }
}
