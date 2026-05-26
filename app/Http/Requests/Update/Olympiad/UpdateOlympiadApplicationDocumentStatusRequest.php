<?php

namespace App\Http\Requests\Update\Olympiad;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOlympiadApplicationDocumentStatusRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'status' => 'required|in:approved,rejected',
            'olympiad_manager_reject_reason' => 'required_if:olympiad_manager_approved,false|nullable|string|max:1000',
        ];
    }
}
