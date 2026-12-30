<?php

namespace App\Http\Requests;

use App\Enums\InstitutionType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MemberProfileForm extends FormRequest
{
    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:120'],
            'institution' => ['required', 'string', 'max:180'],
            'institution_type' => ['required', Rule::enum(InstitutionType::class)],
            'job_title' => ['required', 'string', 'max:120'],
            'phone' => ['required', KvkkForm::PHONE],
        ];
    }
}
