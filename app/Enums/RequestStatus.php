<?php

namespace App\Enums;

enum RequestStatus: string
{
    use HasOptions;

    case New = 'new';
    case InProgress = 'in_progress';
    case Closed = 'closed';

    public function label(): string
    {
        return match ($this) {
            self::New => 'Yeni',
            self::InProgress => 'İşlemde',
            self::Closed => 'Kapatıldı',
        };
    }
}
