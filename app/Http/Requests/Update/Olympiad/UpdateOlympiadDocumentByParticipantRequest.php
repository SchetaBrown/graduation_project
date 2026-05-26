<?php

namespace App\Http\Requests\Update\Olympiad;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOlympiadDocumentByParticipantRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'document_type' => 'required|in:participant_application,participant_consent,manager_application,manager_consent,other',
            'file' => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
        ];
    }
}
