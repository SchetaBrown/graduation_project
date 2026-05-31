<?php

namespace App\Models;

use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['full_name', 'short_name', 'director_full_name', 'inn', 'address', 'email', 'phone'])]
class EducationSchool extends Model
{
    public function managers()
    {
        return $this->hasMany(EducationManager::class);
    }

    public function participants()
    {
        return $this->hasMany(Participant::class);
    }

    public function directions()
    {
        return $this->belongsToMany(EducationDirection::class, 'education_school_education_direction');
    }

    public function olympiadApplications()
    {
        return $this->hasMany(OlympiadApplication::class);
    }

    public function scopeFilter(Builder $query, array $filters = []): Builder
    {
        return $query
            ->when($filters['search'] ?? null, function ($q, $term) {
                $q->where(function ($sub) use ($term) {
                    $sub->where('full_name', 'like', "%{$term}%")
                        ->orWhere('short_name', 'like', "%{$term}%");
                });
            })
            ->when($filters['education_directions'] ?? null, function ($q, $slug) {
                $q->whereHas('directions', fn(Builder $dir) => $dir->where('code', $slug));
            })
            ->when($filters['education_directions'] ?? null, function ($q, $slugs) {
                $slugs = is_array($slugs) ? $slugs : [$slugs];
                $q->whereHas('directions', fn(Builder $dir) => $dir->whereIn('code', $slugs));
            })
            ->when($filters['contact'] ?? null, function ($q, $contact) {
                $q->where(function ($sub) use ($contact) {
                    $sub->where('email', 'like', "%{$contact}%")
                        ->orWhere('phone', 'like', "%{$contact}%");
                });
            })
            ->when($filters['inn'] ?? null, function ($q, $inn) {
                $q->where('inn', 'like', "%{$inn}%");
            })
            ->when($filters['sort'] ?? null, function ($q, $sort) {
                match ($sort) {
                    'name_asc' => $q->orderBy('full_name', 'asc'),
                    'name_desc' => $q->orderBy('full_name', 'desc'),
                    'created_desc' => $q->orderBy('created_at', 'desc'),
                    'created_asc' => $q->orderBy('created_at', 'asc'),
                    default => $q,
                };
            });
    }
}
