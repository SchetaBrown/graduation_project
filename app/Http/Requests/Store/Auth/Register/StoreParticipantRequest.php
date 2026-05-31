<?php

namespace App\Http\Requests\Store\Auth\Register;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class StoreParticipantRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'surname' => ['required', 'string', 'max:100', 'regex:/^[\p{Cyrillic}\p{Latin}\s\-\']+$/u'],
            'name' => ['required', 'string', 'max:100', 'regex:/^[\p{Cyrillic}\p{Latin}\s\-\']+$/u'],
            'patronymic' => ['nullable', 'string', 'max:100', 'regex:/^[\p{Cyrillic}\p{Latin}\s\-\']+$/u'],

            'phone' => ['required', 'string', 'regex:/^\+7\s?\(\d{3}\)\s?\d{3}-\d{2}-\d{2}$/', 'unique:users,phone'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],

            'password' => ['required', 'confirmed', Password::min(8)->letters()->mixedCase()->numbers()],

            'birth_date' => ['required', 'date', 'before:today'],
            'course' => ['required', 'integer', 'min:1', 'max:6'],

            'education_school_id' => ['required', 'exists:education_schools,id'],
            'education_direction_id' => ['required', 'exists:education_directions,id'],

            'role' => ['required', 'in:participant'],
        ];
    }

    public function messages(): array
    {
        return [
            'surname.required' => 'Фамилия обязательна для заполнения.',
            'surname.string' => 'Фамилия должна быть строкой.',
            'surname.max' => 'Фамилия не может превышать 100 символов.',
            'surname.regex' => 'Фамилия может содержать только буквы, пробелы, дефисы и апострофы.',

            'name.required' => 'Имя обязательно для заполнения.',
            'name.string' => 'Имя должно быть строкой.',
            'name.max' => 'Имя не может превышать 100 символов.',
            'name.regex' => 'Имя может содержать только буквы, пробелы, дефисы и апострофы.',

            'patronymic.string' => 'Отчество должно быть строкой.',
            'patronymic.max' => 'Отчество не может превышать 100 символов.',
            'patronymic.regex' => 'Отчество может содержать только буквы, пробелы, дефисы и апострофы.',

            'phone.required' => 'Номер телефона обязателен для заполнения.',
            'phone.string' => 'Номер телефона должен быть строкой.',
            'phone.regex' => 'Телефон должен быть в формате: +7 (999) 123-45-67',
            'phone.unique' => 'Этот номер телефона уже зарегистрирован в системе.',

            'email.required' => 'Email обязателен для заполнения.',
            'email.email' => 'Некорректный формат email адреса.',
            'email.max' => 'Email не может превышать 255 символов.',
            'email.unique' => 'Этот email уже зарегистрирован в системе.',

            'password.required' => 'Пароль обязателен для заполнения.',
            'password.confirmed' => 'Подтверждение пароля не совпадает.',
            'password.min' => 'Пароль должен содержать не менее 8 символов.',
            'password.letters' => 'Пароль должен содержать хотя бы одну букву.',
            'password.mixed' => 'Пароль должен содержать буквы в разных регистрах.',
            'password.numbers' => 'Пароль должен содержать хотя бы одну цифру.',

            'birth_date.required' => 'Дата рождения обязательна для заполнения.',
            'birth_date.date' => 'Некорректный формат даты рождения.',
            'birth_date.before' => 'Дата рождения не может быть в будущем.',

            'course.required' => 'Курс обучения обязателен для заполнения.',
            'course.integer' => 'Курс должен быть числовым значением.',
            'course.min' => 'Курс не может быть меньше 1.',
            'course.max' => 'Курс не может быть больше 6.',

            'education_school_id.required' => 'Необходимо выбрать учебное заведение.',
            'education_school_id.exists' => 'Выбранное учебное заведение не найдено в системе.',

            'education_direction_id.required' => 'Необходимо выбрать направление подготовки.',
            'education_direction_id.exists' => 'Выбранное направление подготовки не найдено в системе.',

            'role.required' => 'Роль пользователя обязательна.',
            'role.in' => 'Недопустимое значение роли.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'role' => 'participant',
        ]);
    }
}
