<?php

namespace App\Http\Resources\Olympiad;

use App\Http\Resources\User\UserResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OlympiadResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'in_contest_limit' => $this->in_contest_limit,
            'out_contest_limit' => $this->out_contest_limit,
            'reg_start' => $this->reg_start,
            'reg_end' => $this->reg_end,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'status' => $this->status,
            'declined_name' => $this->declined_name,
            'olympiad_direction' => $this->whenLoaded('olympiadDirection', function () {
                return [
                    'id' => $this->olympiadDirection->id,
                    'name' => $this->olympiadDirection->name,
                    'slug' => $this->olympiadDirection->slug,
                ];
            }),
            'olympiad_manager' => $this->whenLoaded('olympiadManager', function () {
                return new UserResource($this->olympiadManager);
            }),
        ];
    }
}
