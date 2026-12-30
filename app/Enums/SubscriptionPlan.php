<?php

namespace App\Enums;

enum SubscriptionPlan: string
{
    use HasOptions;

    case Yearly = 'yearly';
    case Monthly = 'monthly';

    public function label(): string
    {
        return match ($this) {
            self::Yearly => 'Yıllık',
            self::Monthly => 'Aylık',
        };
    }
}
