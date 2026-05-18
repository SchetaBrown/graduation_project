<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['surname', 'name', 'patronymic', 'login', 'email', 'phone', 'password', 'role_id',])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements MustVerifyEmail
{
    use SoftDeletes, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function participant()
    {
        return $this->hasOne(Participant::class);
    }

    public function educationManager()
    {
        return $this->hasOne(EducationManager::class);
    }

    public function documents()
    {
        return $this->hasMany(Document::class);
    }

    public function olympiads()
    {
        return $this->belongsToMany(Olympiad::class, 'olympiad_employees');
    }

    public function isEducationManager()
    {
        return $this->role->name === 'Руководитель УЗ';
    }

    public function isAccompanying()
    {
        return $this->role->name === 'Сопровождающий';
    }

    public function isParticipant()
    {
        return $this->role->name === 'Участник';
    }

    public function isAdmin()
    {
        return $this->role->name === 'Администратор';
    }

    public function isOlympiadManager()
    {
        return $this->role->name === 'Ответственный за олимпиаду';
    }

    protected function fullName(): Attribute
    {
        return Attribute::make(
            get: fn() => trim("{$this->surname} {$this->name} {$this->patronymic}"),
        );
    }
}
