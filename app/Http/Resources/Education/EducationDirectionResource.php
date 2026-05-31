<?php

namespace App\Http\Resources\Education;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EducationDirectionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        if ($request->routeIs('admin.*')) {
            return [
                'id' => $this->id,
                'name' => "$this->code $this->name",
            ];
        }
        return [
            'id' => $this->id,
            'code' => $this->code,
            'name' => $this->name,
        ];
    }
}
