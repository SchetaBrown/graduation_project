<?php

namespace App\Models;

use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'code'])]
class EducationDirection extends Model
{
    public function schools()
    {
        return $this->belongsToMany(EducationSchool::class, 'education_school_education_direction');
    }

    public function participants() {
        return $this->hasMany(Participant::class);
    }

    public function olympiadApplications()
    {
        return $this->hasMany(OlympiadApplication::class);
    }

    public function scopeFilter(Builder $query, array $filters = []): Builder
    {
        return $query
            ->when($filters['search'] ?? null, function ($q, $term) {
                $q->where('name', 'like', "%{$term}%");
            })
            ->when($filters['code'] ?? null, function ($q, $code) {
                $q->where('code', 'like', "%{$code}%");
            })
            ->when($filters['sort'] ?? null, function ($q, $sort) {
                match ($sort) {
                    'name_asc' => $q->orderBy('name', 'asc'),
                    'name_desc' => $q->orderBy('name', 'desc'),
                    'code_asc' => $q->orderBy('code', 'asc'),
                    'code_desc' => $q->orderBy('code', 'desc'),
                    default => $q,
                };
            });
    }
}
