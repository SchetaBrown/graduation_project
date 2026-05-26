<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'slug'])]
class OlympiadDirection extends Model
{
    public function olympiads()
    {
        return $this->hasMany(Olympiad::class);
    }

    public function scopeFilter(Builder $query, array $filters = []): Builder
    {
        return $query
            ->when($filters['search'] ?? null, function ($q, $term) {
                $q->where('name', 'like', "%{$term}%");
            });
    }
}
