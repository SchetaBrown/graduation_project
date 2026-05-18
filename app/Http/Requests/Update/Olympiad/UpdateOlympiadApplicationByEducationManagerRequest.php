<?php

namespace App\Http\Requests\Update\Olympiad;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateOlympiadApplicationByEducationManagerRequest extends FormRequest
{
    public function rules(): array
    {
        // dd($this);
        return [
            'education_manager_approved' => ['required', 'boolean'],

            'education_manager_reject_reason' => [
                'string',
                'max:500',
            ],

            'contest_status' => [
                'sometimes',
                Rule::in(['in_contest', 'out_of_contest']),
            ],
        ];
    }
}
