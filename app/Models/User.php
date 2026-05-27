<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Models\EmployeeLifecycle\Complaint;
use App\Models\EmployeeLifecycle\Warning;
use App\Models\recruitment\CandidateAssessment;
use App\Models\recruitment\Interview;
use App\Models\User_Roles\Role;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $guarded = [];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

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
        ];
    }

    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function warnings()
    {
        return $this->hasMany(Warning::class, 'manager_id', 'id');
    }


    public function againsts(): MorphMany
    {
        return $this->morphMany(Complaint::class, 'againstable');
    }

    public function complaints()
    {
        return $this->hasMany(Complaint::class, 'assigned_to_id', 'id');
    }

    public function candidateAssessments()
    {
        return $this->hasMany(CandidateAssessment::class, 'user_id', 'id');
    }

    public function interviews(): HasMany
    {
        return $this->hasMany(Interview::class, 'user_id', 'id');
    }
}