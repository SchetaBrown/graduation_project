<?php

namespace App\Http\Requests\Update\Document\Application;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class UpdateOlympiadGroupDocumentByEducationManagerRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'type' => 'in:manager_consent,manager_application,manager_participant_order',
            'file' => 'required|file|mimes:docx,pdf,jpg,png|max:10240',
        ];
    }

    public function messages(): array
    {
        return [
            'type.in' => 'Неверный тип документа руководителя.',
            'file.max' => 'Размер файла не должен превышать 10 МБ.',
            'file.mimes' => 'Допустимые форматы: PDF, JPG, PNG.',
        ];
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new ValidationException(
            $validator,
            redirect()->back()->with('error', 'Невозможно обновить данные.')
        );
    }
}
