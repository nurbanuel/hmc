<?php

namespace App\Admin\Resources;

use App\Admin\Field;
use App\Admin\Resource;
use App\Enums\InstitutionType;
use App\Enums\MemberStatus;
use App\Models\Member;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class MemberResource extends Resource
{
    public function model(): string
    {
        return Member::class;
    }

    public function key(): string
    {
        return 'uyeler';
    }

    public function label(): string
    {
        return 'Üyeler';
    }

    public function singular(): string
    {
        return 'Üye';
    }

    public function group(): string
    {
        return 'Üyelik';
    }

    public function canCreate(): bool
    {
        return false;
    }

    public function description(): string
    {
        return 'Üyelik başvuruları “Onay Bekliyor” durumunda gelir. Üyenin giriş yapabilmesi için durumu “Aktif” yapın.';
    }

    public function columns(): array
    {
        return ['full_name' => 'Ad Soyad', 'institution' => 'Kurum', 'email' => 'E-posta', 'status' => 'Durum', 'created_at' => 'Başvuru'];
    }

    public function fields(?Model $record = null): array
    {
        return [
            Field::select('status', 'Üyelik durumu', MemberStatus::options())->required(),
            Field::text('full_name', 'Ad Soyad', 120)->required(),
            Field::text('institution', 'Kurum', 180)->required(),
            Field::select('institution_type', 'Kurum türü', InstitutionType::options())->required(),
            Field::text('job_title', 'Unvan / Görev', 120),
            Field::email('email', 'E-posta')->required()->rules(Rule::unique('members', 'email')->ignore($record?->getKey())),
            Field::text('phone', 'Telefon', 20)->required(),
            Field::readonly('created_at', 'Başvuru tarihi'),
            Field::readonly('kvkk_accepted_at', 'KVKK onay tarihi'),
            Field::readonly('last_login_at', 'Son giriş'),
        ];
    }

    public function badge(): int
    {
        return Member::where('status', MemberStatus::Pending)->count();
    }
}
