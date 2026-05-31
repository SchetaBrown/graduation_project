<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'qualification_score',
    'status',
    'education_manager_approved',
    'education_manager_reject_reason',
    'education_manager_reviewed_at',
    'olympiad_manager_approved',
    'olympiad_manager_reject_reason',
    'olympiad_manager_reviewed_at',
    'contest_status',
    'participant_full_name',
    'participant_course',
    'olympiad_group_id',
    'olympiad_id',
    'participant_education_school_id',
    'participant_education_direction_id',
    'participant_id',
    'education_manager_id',
])]
class OlympiadApplication extends Model
{
    protected function casts(): array
    {
        return [
            'education_manager_approved' => 'boolean',
            'olympiad_manager_approved' => 'boolean',
            'education_manager_reviewed_at' => 'datetime',
            'olympiad_manager_reviewed_at' => 'datetime'
        ];
    }

    public function participant()
    {
        return $this->belongsTo(Participant::class);
    }

    public function olympiad()
    {
        return $this->belongsTo(Olympiad::class);
    }

    public function educationManager()
    {
        return $this->belongsTo(EducationManager::class);
    }

    public function olympiadApplicationDocuments()
    {
        return $this->hasMany(OlympiadApplicationDocument::class);
    }

    public function group()
    {
        return $this->belongsTo(OlympiadGroup::class, 'olympiad_group_id');
    }

    public function participantEducationSchool()
    {
        return $this->belongsTo(EducationSchool::class, 'participant_education_school_id');
    }

    public function participantEducationDirection()
    {
        return $this->belongsTo(EducationDirection::class, 'participant_education_direction_id');
    }

    // Мутаторы
    protected function createdAt(): Attribute
    {
        return Attribute::make(
            get: function ($value) {
                $carbon = new Carbon($value);
                return $carbon->format('d.m.Y H:i');
            }
        );
    }

    // Скоупы
    public function scopeDraft($q)
    {
        return $q->where('status', 'draft');
    }
    public function scopePendingManager($q)
    {
        return $q->where('status', 'pending_manager');
    }
    public function scopePendingOlympiad($q)
    {
        return $q->where('status', 'pending_olympiad');
    }
    public function scopeApproved($q)
    {
        return $q->where('status', 'approved');
    }
    public function scopeRejected($q)
    {
        return $q->whereIn('status', ['rejected', 'rejected_olympiad']);
    }

    public function scopeFilter($query, array $filters)
    {
        return $query
            ->when(!empty($filters['email']), function (Builder $q) use ($filters) {
                $q->whereHas('participant.user', function (Builder $q) use ($filters) {
                    $q->where('email', 'like', "%{$filters['email']}%");
                });
            })
            ->when(!empty($filters['status']), function (Builder $q) use ($filters) {
                $q->where('status', $filters['status']);
            })
            ->when(!empty($filters['contest_type']), function (Builder $q) use ($filters) {
                $q->where('contest_status', $filters['contest_type']);
            })
            ->when($filters['status'] ?? null, function ($q, $status) {
                $q->where('status', $status);
            })
            ->when($filters['year'] ?? null, function ($q, $year) {
                $q->whereHas('olympiad', function ($olympiadQuery) use ($year) {
                    $olympiadQuery->whereYear('reg_start', $year);
                });
            });
        ;
    }



    // Другие методы
    public static function getStatuses()
    {
        return [
            'pending_education_manager' => 'На рассмотрении у руководителя',
            'pending_olympiad_manager' => 'На рассмотрении у ответственного',
            'approved' => 'Принят',
            'rejected' => 'Отклонен',
            'in_contest' => 'В конкурсе',
            'out_of_contest' => 'Вне конкурса',
        ];
    }
}
