<?php

namespace App\Http\Requests\Update\Olympiad\Application;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOlympiadApplicationContestStatusRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'contest_status' => 'required|in:in_contest,out_of_contest',
        ];
    }
}
