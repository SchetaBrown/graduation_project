<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'needs_hotel',
    'check_in',
    'check_out',
    'participant_count',
    'status',
    'olympiad_id',
    'education_manager_id',
    'consent_document_id',
    'application_document_id'
])]
class OlympiadGroup extends Model
{
    protected function casts(): array
    {
        return [
            'needs_hotel' => 'boolean',
            'participant_count' => 'integer',
            'check_in' => 'datetime',
            'check_out' => 'datetime',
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

    public function educationManager()
    {
        return $this->belongsTo(EducationManager::class, 'education_manager_id');
    }

    public function olympiadGroupDocuments()
    {
        return $this->hasMany(OlympiadGroupDocument::class);
    }

    public function updatedDocument()
    {
        return $this->belongsTo(Document::class, 'update_document_id');
    }
}
