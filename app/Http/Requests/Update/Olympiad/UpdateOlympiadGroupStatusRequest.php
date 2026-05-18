<?php

namespace App\Http\Requests\Update\Olympiad;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOlympiadGroupStatusRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'status' => 'required|in:confirmed,cancelled',
        ];
    }
}
