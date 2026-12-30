<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Public form that requires KVKK consent; stores the consent time instead of the checkbox.
 */
abstract class KvkkForm extends FormRequest
{
    public const PHONE = 'regex:/^\+?[0-9\s()\-]{10,20}$/';

    abstract protected function fields(): array;

    public function rules(): array
    {
        return $this->fields() + ['kvkk' => ['accepted']];
    }

    public function payload(): array
    {
        return $this->safe()->except('kvkk') + ['kvkk_accepted_at' => now()];
    }
}
