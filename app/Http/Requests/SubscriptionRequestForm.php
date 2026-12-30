<?php

namespace App\Http\Requests;

use App\Enums\InstitutionType;
use App\Enums\SubscriptionPlan;
use Illuminate\Validation\Rule;

class SubscriptionRequestForm extends KvkkForm
{
    protected function fields(): array
    {
        return [
            'institution' => ['required', 'string', 'max:180'],
            'institution_type' => ['required', Rule::enum(InstitutionType::class)],
            'contact_name' => ['required', 'string', 'max:120'],
            'job_title' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'phone' => ['required', self::PHONE],
            'user_count' => ['required', 'integer', 'between:1,1000'],
            'plan' => ['required', Rule::enum(SubscriptionPlan::class)],
            'message' => ['nullable', 'string', 'max:3000'],
        ];
    }
}
