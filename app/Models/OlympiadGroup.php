<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'olympiad_id',
    'education_manager_id',
    'needs_hotel',
    'check_in',
    'check_out',
    'status',
    'consent_document_id',
    'application_document_id'
])]
class OlympiadGroup extends Model
{
    protected function casts(): array
    {
        return [
            'needs_hotel' => 'boolean',
            'check_in' => 'date',
            'check_out' => 'date'
        ];
    }

    public function olympiadApplications()
    {
        return $this->hasMany(OlympiadApplication::class);
    }

    public function olympiad()
    {
        return $this->belongsTo(Olympiad::class);
    }

    public function manager()
    {
        return $this->belongsTo(EducationManager::class, 'education_manager_id');
    }

    public function consentDocument()
    {
        return $this->belongsTo(Document::class, 'consent_document_id');
    }

    public function applicationDocument()
    {
        return $this->belongsTo(Document::class, 'application_document_id');
    }

    public function participants()
    {
        return $this->belongsToMany(Participant::class, 'group_participant', 'olympiad_group_id', 'participant_id');
    }
}
