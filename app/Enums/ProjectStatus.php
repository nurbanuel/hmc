<?php

namespace App\Enums;

enum ProjectStatus: string
{
    use HasOptions;

    case Planning = 'planning';
    case InProgress = 'in_progress';
    case OnHold = 'on_hold';
    case Completed = 'completed';

    public function label(): string
    {
        return match ($this) {
            self::Planning => 'Planlama',
            self::InProgress => 'Devam Ediyor',
            self::OnHold => 'Beklemede',
            self::Completed => 'Tamamlandı',
        };
    }
}
