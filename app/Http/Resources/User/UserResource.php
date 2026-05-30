<?php

namespace App\Http\Resources\User;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'surname' => $this->surname,
            'name' => $this->name,
            'patronymic' => $this->patronymic,
            'email' => $this->email,
            'phone' => $this->email,
            'role' => $this->whenLoaded('role', function () {
                return [
                    'name' => $this->role->name,
                    'slug' => $this->role->slug,
                ];
            }),
        ];
    }
}
