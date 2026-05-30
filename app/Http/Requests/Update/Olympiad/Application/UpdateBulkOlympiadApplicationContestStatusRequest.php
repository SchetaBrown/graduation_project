<?php

namespace App\Http\Requests\Update\Olympiad\Application;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBulkOlympiadApplicationContestStatusRequest extends FormRequest
{


    public function rules(): array
    {
        return [
            'application_ids' => 'required|array|min:1',
            'application_ids.*' => 'required|integer|exists:olympiad_applications,id',
            'contest_status' => 'required|in:in_contest,out_of_contest',
        ];
    }
}
