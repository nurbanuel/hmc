<?php

namespace App\Models;

use App\Enums\InstitutionType;
use App\Enums\MemberStatus;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Member extends Authenticatable
{
    protected $fillable = [
        'full_name', 'institution', 'institution_type', 'job_title', 'email', 'phone',
        'password', 'status', 'kvkk_accepted_at', 'last_login_at',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'status' => MemberStatus::class,
            'institution_type' => InstitutionType::class,
            'kvkk_accepted_at' => 'datetime',
            'last_login_at' => 'datetime',
        ];
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class)->latest('updated_at');
    }

    public function isActive(): bool
    {
        return $this->status === MemberStatus::Active;
    }
}
