<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['user_id', 'education_school_id', 'education_direction_id', 'course', 'birth_date'])]
class Participant extends Model
{
    protected function casts(): array
    {
        return [
            'birth_date' => 'date'
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function educationSchool()
    {
        return $this->belongsTo(EducationSchool::class);
    }

    public function educationDirection()
    {
        return $this->belongsTo(EducationDirection::class);
    }

    public function applications()
    {
        return $this->hasMany(OlympiadApplication::class);
    }

    public function groups()
    {
        return $this->belongsToMany(OlympiadGroup::class, 'group_participant', 'participant_id', 'olympiad_group_id', );
    }
}
