<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'slug'])]
class ParticipantType extends Model
{
    public function olympiads()
    {
        return $this->belongsToMany(Olympiad::class, 'olympiad_participant_type');
    }
}
