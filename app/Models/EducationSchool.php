<?php

namespace App\Models;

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

    public function olympiadApplications() {
        return $this->hasMany(OlympiadApplication::class);
    }
}
