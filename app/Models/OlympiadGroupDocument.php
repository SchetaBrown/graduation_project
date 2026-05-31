<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['status', 'olympiad_manager_approved', 'olympiad_manager_reject_reason', 'olympiad_manager_reviewed_at', 'olympiad_group_id', 'update_document_id', 'sample_document_id'])]
class OlympiadGroupDocument extends Model
{
    public function olympiadGroup()
    {
        return $this->belongsTo(OlympiadGroup::class);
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
