<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class ServiceRequestForm extends KvkkForm
{
    protected function fields(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:120'],
            'institution' => ['required', 'string', 'max:180'],
            'job_title' => ['nullable', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'phone' => ['required', self::PHONE],
            'service_id' => ['nullable', Rule::exists('services', 'id')->where('is_active', true)],
            'subject' => ['required', 'string', 'max:200'],
            'message' => ['required', 'string', 'min:20', 'max:5000'],
        ];
    }

    public function payload(): array
    {
        return ['job_title' => (string) $this->validated('job_title')] + parent::payload();
    }
}
