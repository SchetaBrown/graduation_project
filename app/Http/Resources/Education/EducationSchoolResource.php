<?php

namespace App\Http\Resources\Education;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EducationSchoolResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        if ($request->routeIs('register.*')) {
            return [
                'id' => $this->id,
                'full_name' => $this->full_name,
                'directions' => $this->whenLoaded('directions', function () {
                    return $this->directions->map(function ($direction) {
                        return [
                            'id' => $direction->id,
                            'name' => $direction->code . ' ' . $direction->name,
                        ];
                    });
                }),
            ];
        }

        return [
            'id' => $this->id,
            'name' => $this->short_name ?? $this->full_name,
            'inn' => $this->inn,
        ];
    }
}
