<?php

namespace App\Http\Resources\Olympiad;

use App\Http\Resources\Document\OlympiadApplicationDocumentResource;
use App\Http\Resources\User\EducationManagerResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OlympiadParticipantApplicationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status,
            'qualification_score' => $this->qualification_score ?? 0,
            'contest_status' => $this->contest_status,

            'education_manager_review' => [
                'approved' => $this->education_manager_approved,
                'reject_reason' => $this->education_manager_reject_reason,
                'reviewed_at' => $this->education_manager_reviewed_at?->toISOString(),
            ],
            'olympiad_manager_review' => [
                'approved' => $this->olympiad_manager_approved,
                'reject_reason' => $this->olympiad_manager_reject_reason,
                'reviewed_at' => $this->olympiad_manager_reviewed_at?->toISOString(),
            ],

            'education_manager' => $this->whenLoaded('educationManager', fn() => new EducationManagerResource($this->educationManager)),

            'olympiad' => $this->whenLoaded('olympiad', fn() => new OlympiadResource($this->olympiad)),

            'documents' => $this->whenLoaded(
                'olympiadApplicationDocuments',
                fn() =>
                OlympiadApplicationDocumentResource::collection($this->olympiadApplicationDocuments)
            ),
            'participant' => [
                'full_name' => $this->participant_full_name
            ],

            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
