<?php

namespace App\Http\Requests\Update\Olympiad;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBulkOlympiadApplicationRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'application_ids' => 'required|array|min:1',
            'application_ids.*' => 'required|integer|exists:olympiad_applications,id',
            'status' => 'required|in:pending_olympiad_manager,rejected',
            'education_manager_reject_reason' => 'required_if:status,rejected|nullable|string|max:1000',
        ];
    }
}
