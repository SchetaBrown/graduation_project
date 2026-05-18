<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'description', 'slug', 'publish_date', 'olympiad_id'])]
class OlympiadNew extends Model
{
    protected function casts(): array
    {
        return [
            'publish_date' => 'datetime',
        ];
    }

    public function olympiad()
    {
        return $this->belongsTo(Olympiad::class);
    }

    public function scopeWhereSlug(Builder $q, $slug)
    {
        return $q->where('slug', $slug);
    }
}
