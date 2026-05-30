<?php

namespace App\Http\Resources\User;

use App\Http\Resources\Education\EducationDirectionResource;
use App\Http\Resources\Education\EducationSchoolResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ParticipantResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'direction' => $this->whenLoaded('educationDirection', function () {
                return new EducationDirectionResource($this->educationDirection);
            }),
            'school' => $this->whenLoaded('educationSchool', function () {
                return new EducationSchoolResource($this->educationSchool);
            }),
            'user' => $this->whenLoaded('user', function () {
                return new UserResource($this->user);
            }),
        ];
    }
}
