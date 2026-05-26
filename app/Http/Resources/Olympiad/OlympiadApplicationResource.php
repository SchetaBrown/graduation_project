<?php

namespace App\Http\Resources\Olympiad;

use App\Http\Resources\Document\OlympiadApplicationDocumentResource;
use App\Http\Resources\Education\EducationDirectionResource;
use App\Http\Resources\Education\EducationSchoolResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OlympiadApplicationResource extends JsonResource
{

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'qualification_score' => $this->qualification_score,
            'participant_full_name' => $this->participant_full_name,
            'participant_course' => $this->participant_course,
            'status' => $this->status,
            'contest_status' => $this->contest_status,
            'education_manager_approved' => $this->education_manager_approved,
            'education_manager_reject_reason' => $this->education_manager_reject_reason,
            'education_manager_reviewed_at' => $this->education_manager_reviewed_at,
            'olympiad_manager_approved' => $this->olympiad_manager_approved,
            'olympiad_manager_reject_reason' => $this->olympiad_manager_reject_reason,
            'olympiad_manager_reviewed_at' => $this->olympiad_manager_reviewed_at,
            'participant_documents' => $this->whenLoaded('olympiadApplicationDocuments', function () {
                return OlympiadApplicationDocumentResource::collection($this->olympiadApplicationDocuments);
            }),
            'education_manager' => $this->whenLoaded('educationManager', function () {
                return $this->educationManager->user->getFullNameAttribute();
            }),
            'participant_education_school' => $this->whenLoaded('participantEducationSchool', function () {
                return new EducationSchoolResource($this->participantEducationSchool);
            }),
            'participant_education_direction' => $this->whenLoaded('participantEducationDirection', function () {
                return new EducationDirectionResource($this->participantEducationDirection);
            }),
        ];
    }
}
