<?php

namespace App\Http\Resources\Document;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OlympiadGroupDocumentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status,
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
