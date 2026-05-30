<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['user_id', 'path', 'status', 'type'])]
class Document extends Model
{
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function olympiadApplicationDocuments()
    {
        return $this->hasMany(OlympiadApplicationDocument::class);
    }

    public function olympiadGroupDocuments()
    {
        return $this->hasMany(OlympiadGroupDocument::class);
    }
}
