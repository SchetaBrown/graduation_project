<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'status',
    'education_manager_approved',
    'education_manager_reject_reason',
    'education_manager_reviewed_at',
    'olympiad_manager_approved',
    'olympiad_manager_reject_reason',
    'olympiad_manager_reviewed_at',
    'olympiad_application_id',
    'update_document_id',
    'sample_document_id'
])]
class OlympiadApplicationDocument extends Model
{
    protected function casts(): array
    {
        return [
            'education_manager_reviewed_at' => 'datetime',
            'olympiad_manager_reviewed_at' => 'datetime',
        ];
    }

    public function application()
    {
        return $this->belongsTo(OlympiadApplication::class);
    }

    public function sampleDocument()
    {
        return $this->belongsTo(Document::class, 'sample_document_id');
    }

    public function updatedDocument()
    {
        return $this->belongsTo(Document::class, 'update_document_id');
    }
}
