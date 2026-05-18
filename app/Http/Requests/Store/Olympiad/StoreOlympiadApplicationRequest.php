<?php

namespace App\Http\Requests\Store\Olympiad;

use Illuminate\Foundation\Http\FormRequest;

class StoreOlympiadApplicationRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'participant_id' => ['required', 'exists:participants,id'],
            'education_manager_id' => ['required', 'exists:education_managers,id'],
        ];
    }
}
