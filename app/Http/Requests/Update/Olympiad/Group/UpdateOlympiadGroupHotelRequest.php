<?php

namespace App\Http\Requests\Update\Olympiad\Group;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOlympiadGroupHotelRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'needs_hotel' => 'required|boolean',
            'participant_count' => 'nullable|integer|min:1|max:255',
            'check_in' => 'nullable|date',
            'check_out' => 'nullable|date|after:check_in',
        ];
    }

    public function messages(): array
    {
        return [
            'check_out.after' => 'Дата выезда должна быть позже даты заезда.',
            'participant_count.max' => 'Максимальное количество участников: 255.',
        ];
    }
}
