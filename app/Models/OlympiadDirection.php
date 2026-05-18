<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'slug'])]
class OlympiadDirection extends Model
{
    public function olympiads()
    {
        return $this->hasMany(Olympiad::class);
    }
}
