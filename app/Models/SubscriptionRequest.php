<?php

namespace App\Models;

use App\Enums\InstitutionType;
use App\Enums\RequestStatus;
use App\Enums\SubscriptionPlan;
use Illuminate\Database\Eloquent\Model;

class SubscriptionRequest extends Model
{
    protected $fillable = ['institution', 'institution_type', 'contact_name', 'job_title', 'email', 'phone', 'user_count', 'plan', 'message', 'status', 'is_read', 'kvkk_accepted_at'];

    protected function casts(): array
    {
        return [
            'institution_type' => InstitutionType::class,
            'plan' => SubscriptionPlan::class,
            'status' => RequestStatus::class,
            'is_read' => 'boolean',
            'kvkk_accepted_at' => 'datetime',
        ];
    }
}
