<?php

namespace App\Http\Resources\Group;

use App\Http\Resources\Document\DocumentResource;
use App\Http\Resources\Document\OlympiadGroupDocumentResource;
use App\Http\Resources\Education\EducationSchoolResource;
use App\Http\Resources\Olympiad\OlympiadApplicationResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OlympiadGroupResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status,
            'needs_hotel' => (bool) $this->needs_hotel,
            'check_in' => $this->check_in?->format('d.m.Y'),
            'check_out' => $this->check_out?->format('d.m.Y'),

            'education_manager' => [
                'id' => $this->educationManager->id,
                'full_name' => $this->educationManager->user->getFullNameAttribute(),
                'email' => $this->educationManager->user->email,
                'phone' => $this->educationManager->user->phone,
                'school' => new EducationSchoolResource($this->whenLoaded('educationSchool')),
            ],

            'education_manager_documents' => $this->whenLoaded('olympiadGroupDocuments', function () {
                return OlympiadGroupDocumentResource::collection($this->olympiadGroupDocuments);
            }),

            'applications' => OlympiadApplicationResource::collection($this->whenLoaded('olympiadApplications')),
        ];
    }
}
