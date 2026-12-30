<?php

namespace App\Http\Requests;

use App\Enums\InstitutionType;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class MemberRegisterForm extends KvkkForm
{
    protected function prepareForValidation(): void
    {
        $this->merge(['email' => mb_strtolower((string) $this->input('email'))]);
    }

    protected function fields(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:120'],
            'institution' => ['required', 'string', 'max:180'],
            'institution_type' => ['required', Rule::enum(InstitutionType::class)],
            'job_title' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190', 'unique:members,email'],
            'phone' => ['required', self::PHONE],
            'password' => ['required', 'confirmed', Password::min(8)->max(72)],
        ];
    }

    public function messages(): array
    {
        return ['email.unique' => 'Bu e-posta adresiyle daha önce başvuru yapılmış.'];
    }
}
