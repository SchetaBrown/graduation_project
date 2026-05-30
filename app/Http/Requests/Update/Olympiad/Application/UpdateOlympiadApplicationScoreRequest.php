<?php

namespace App\Http\Requests\Update\Olympiad\Application;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class UpdateOlympiadApplicationScoreRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'scores' => 'required|array|min:1',
            'scores.*.id' => 'required|integer|exists:olympiad_applications,id',
            'scores.*.qualification_score' => 'required|numeric|min:0|max:100',
        ];
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new ValidationException(
            $validator,
            redirect()->back()->with('error', 'Невозможно обновить данные: проверьте баллы и ID заявок.')
        );
    }
}
