<?php

namespace App\Http\Requests;

class ContactMessageForm extends KvkkForm
{
    protected function fields(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'phone' => ['nullable', self::PHONE],
            'subject' => ['required', 'string', 'max:200'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ];
    }

    public function payload(): array
    {
        return ['phone' => (string) $this->validated('phone')] + parent::payload();
    }
}
