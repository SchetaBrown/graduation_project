<?php

namespace App\Http\Requests\Store\Olympiad;

use Illuminate\Foundation\Http\FormRequest;

class StoreOlympiadNewRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'olympiad_id' => 'required|exists:olympiads,id',
        ];
    }
}
