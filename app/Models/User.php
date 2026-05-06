<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'verified'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    const ROLE_GENERAL = 'general';
    const ROLE_MURID = 'murid';
    const ROLE_GURU = 'guru';
    const ROLE_OPERATOR = 'operator';

    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public function isGeneral() { return $this->role === self::ROLE_GENERAL; }
    public function isMurid() { return $this->role === self::ROLE_MURID; }
    public function isGuru() { return $this->role === self::ROLE_GURU; }
    public function isOperator() { return $this->role === self::ROLE_OPERATOR; }
    public function isVerified() { return $this->verified; }

    public function taughtClasses()
    {
        return $this->hasMany(ClassRoom::class, 'teacher_id');
    }

    public function enrolledClasses()
    {
        return $this->belongsToMany(ClassRoom::class, 'enrollments');
    }

    public function materials()
    {
        return $this->hasMany(Material::class, 'teacher_id');
    }

    public function activities()
    {
        return $this->hasMany(UserActivity::class);
    }

    public function quizResults()
    {
        return $this->hasMany(QuizResult::class);
    }

    public function answers()
    {
        return $this->hasMany(Answer::class);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'verified' => 'boolean',
        ];
    }
}
