<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

#[Fillable(['surname', 'name', 'patronymic', 'login', 'email', 'phone', 'password', 'role_id'])]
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

    protected static function booted(): void
    {
        static::creating(function (User $user) {
            if (empty($user->login)) {
                $user->login = '';
            }
        });
    }

    protected function login(): Attribute
    {
        return Attribute::make(
            get: fn($value) => $value,
            set: function ($value) {
                if (!empty($value)) {
                    return Str::slug($value, '_');
                }

                $surname = Str::transliterate($this->attributes['surname'] ?? 'user');
                $surname = preg_replace('/[^a-z0-9]/i', '', strtolower($surname));

                $first = mb_strtolower(mb_substr($this->attributes['name'] ?? 'x', 0, 1, 'UTF-8'), 'UTF-8');
                $second = mb_strtolower(mb_substr($this->attributes['patronymic'] ?? 'x', 0, 1, 'UTF-8'), 'UTF-8');

                $first = ctype_alpha($first) ? $first : 'x';
                $second = ctype_alpha($second) ? $second : 'x';

                return sprintf('%s_%s%s_%s', $surname, $first, $second, Str::random(6));
            },
        );
    }

    protected function phone(): Attribute
    {
        return Attribute::make(
            get: fn($value) => $value ? $this->formatPhone($value) : null,
            set: fn($value) => $this->cleanPhone($value),
        );
    }

    private function cleanPhone($value): string
    {
        if (empty($value))
            return '';
        $clean = preg_replace('/[^\d+]/', '', $value);

        if (str_starts_with($clean, '8')) {
            $clean = '+7' . substr($clean, 1);
        } elseif (str_starts_with($clean, '7') && strlen($clean) === 11) {
            $clean = '+' . $clean;
        }

        return $clean;
    }

    private function formatPhone($value): string
    {
        $digits = preg_replace('/\D/', '', $value);

        if (strlen($digits) === 11 && str_starts_with($digits, '7')) {
            return sprintf(
                '+7 (%s) %s-%s-%s',
                substr($digits, 1, 3),
                substr($digits, 4, 3),
                substr($digits, 7, 2),
                substr($digits, 9, 2)
            );
        }

        return $value;
    }

    // Роли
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

    public function olympiadEmployees()
    {
        return $this->belongsToMany(Olympiad::class, 'olympiad_employees');
    }

    public function olympiadManagers()
    {
        return $this->hasMany(Olympiad::class, 'olympiad_manager_id');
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

    public function getFullNameAttribute()
    {
        return "{$this->surname} {$this->name} {$this->patronymic}";
    }
}
