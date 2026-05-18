<?php

namespace App\Http\Requests\Update\Olympiad;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOlympiadDocumentByParticipantRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'files' => 'required|array|min:1',
            'files.*' => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
        ];
    }

    public function messages(): array
    {
        return [
            'files.required' => 'Выберите хотя бы один файл.',
            'files.*.mimes' => 'Допустимые форматы: PDF, DOC, DOCX, JPG, PNG.',
            'files.*.max' => 'Максимальный размер файла: 10 МБ.',
        ];
    }
}
