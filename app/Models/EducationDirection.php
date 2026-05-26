<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'code'])]
class EducationDirection extends Model
{
    public function schools()
    {
        return $this->belongsToMany(EducationSchool::class, 'education_school_education_direction');
    }

    public function olympiadApplications()
    {
        return $this->hasMany(OlympiadApplication::class);
    }
}
