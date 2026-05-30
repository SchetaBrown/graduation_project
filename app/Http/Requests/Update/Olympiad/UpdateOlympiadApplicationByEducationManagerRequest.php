<?php

namespace App\Http\Requests\Update\Olympiad;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOlympiadApplicationByEducationManagerRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'status' => 'required|in:pending_olympiad_manager,rejected',
            'education_manager_reject_reason' => 'required_if:status,rejected|nullable|string|max:1000',
        ];
    }
}
