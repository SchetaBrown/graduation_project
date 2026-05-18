<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['user_id', 'education_school_id', 'is_verified_by_admin', 'rejection_reason'])]
class EducationManager extends Model
{
    protected function casts(): array
    {
        return [
            'is_verified_by_admin' => 'boolean'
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

    public function applications()
    {
        return $this->hasMany(OlympiadApplication::class);
    }

    public function groups()
    {
        return $this->hasMany(OlympiadGroup::class);
    }
}
