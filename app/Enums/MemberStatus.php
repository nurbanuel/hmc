<?php

namespace App\Enums;

enum MemberStatus: string
{
    use HasOptions;

    case Pending = 'pending';
    case Active = 'active';
    case Passive = 'passive';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Onay Bekliyor',
            self::Active => 'Aktif',
            self::Passive => 'Pasif',
        };
    }
}
