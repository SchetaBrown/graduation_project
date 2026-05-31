<?php

namespace App\Http\Resources\Document;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OlympiadApplicationDocumentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status,
            'education_manager_approved' => $this->education_manager_approved,
            'education_manager_reject_reason' => $this->education_manager_reject_reason,
            'education_manager_reviewed_at' => $this->education_manager_reviewed_at,
            'olympiad_manager_approved' => $this->olympiad_manager_approved,
            'olympiad_manager_reject_reason' => $this->olympiad_manager_reject_reason,
            'olympiad_manager_reviewed_at' => $this->olympiad_manager_reviewed_at,
            'sample_document' => $this->whenLoaded('sampleDocument', function () {
                return new DocumentResource($this->sampleDocument);
            }),
            'updated_document' => $this->whenLoaded('updatedDocument', function () {
                return new DocumentResource($this->updatedDocument);
            }),
        ];
    }
}
