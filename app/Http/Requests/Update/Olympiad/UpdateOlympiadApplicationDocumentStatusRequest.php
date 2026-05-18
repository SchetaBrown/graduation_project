<?php

namespace App\Http\Requests\Update\Olympiad;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOlympiadApplicationDocumentStatusRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'olympiad_manager_status' => 'required|in:approved,rejected',
            'olympiad_manager_reject_reason' => 'required_if:olympiad_manager_status,rejected|nullable|string|max:1000',
            'document_id' => 'required|exists:documents,id'
        ];
    }
}
