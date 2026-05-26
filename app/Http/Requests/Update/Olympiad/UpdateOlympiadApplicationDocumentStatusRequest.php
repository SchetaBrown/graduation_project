<?php

namespace App\Http\Requests\Update\Olympiad;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOlympiadApplicationDocumentStatusRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'olympiad_manager_approved' => 'required|boolean',
            'olympiad_manager_reject_reason' => 'required_if:olympiad_manager_approved,false|nullable|string|max:1000',
            'document_id' => 'required|exists:documents,id'
        ];
    }
}
