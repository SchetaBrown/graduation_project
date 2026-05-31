<?php

namespace App\Models;

use App\Enums\Status;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'name',
    'slug',
    'description',
    'in_contest_limit',
    'out_contest_limit',
    'reg_start',
    'reg_end',
    'start_date',
    'end_date',
    'status',
    'olympiad_direction_id'
])]
class Olympiad extends Model
{
    protected function casts(): array
    {
        return [
            'reg_start' => 'datetime',
            'reg_end' => 'datetime',
            'start_date' => 'datetime',
            'end_date' => 'datetime'
        ];
    }

    public function direction()
    {
        return $this->belongsTo(OlympiadDirection::class, 'olympiad_direction_id');
    }

    public function applications()
    {
        return $this->hasMany(OlympiadApplication::class);
    }

    public function groups()
    {
        return $this->hasMany(OlympiadGroup::class);
    }

    public function news()
    {
        return $this->hasMany(OlympiadNew::class);
    }

    public function participantTypes()
    {
        return $this->belongsToMany(ParticipantType::class, 'olympiad_participant_type');
    }

    public function employees()
    {
        return $this->belongsToMany(User::class, 'olympiad_employees');
    }

    public function olympiadManager()
    {
        return $this->belongsTo(User::class);
    }

    // Другие методы
    public static function getStatuses(): array
    {
        return [
            Status::REGISTER_OPEN => 'Регистрация открыта',
            Status::REGISTER_CLOSED => 'Регистрация закрыта',
            Status::COMPLETED => 'Завершена',
            Status::WILL_BE_AVAILABLE => 'Скоро',
        ];
    }

    // Скоупы
    public function scopeFilter(Builder $query, array $filters = []): Builder
    {
        return $query
            ->when($filters['search'] ?? null, function ($q, $term) {
                $q->where('name', 'like', "%{$term}%");
            })
            ->when($filters['direction'] ?? null, function ($q, $slug) {
                $q->whereHas('direction', fn(Builder $dir) => $dir->where('slug', $slug));
            })
            ->when($filters['status'] ?? null, function ($q, $status) {
                $q->where('status', $status);
            });
    }

    public function scopeWhereSlug($q, string $slug)
    {
        $q->where('slug', $slug);
    }
}
