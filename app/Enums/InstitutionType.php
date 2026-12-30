<?php

namespace App\Enums;

enum InstitutionType: string
{
    use HasOptions;

    case Municipality = 'municipality';
    case PublicInstitution = 'public';
    case University = 'university';
    case DevelopmentAgency = 'development_agency';
    case Private = 'private';
    case Ngo = 'ngo';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::Municipality => 'Belediye',
            self::PublicInstitution => 'Kamu Kurumu',
            self::University => 'Üniversite',
            self::DevelopmentAgency => 'Kalkınma Ajansı',
            self::Private => 'Özel Sektör',
            self::Ngo => 'Sivil Toplum Kuruluşu',
            self::Other => 'Diğer',
        };
    }
}
