<?php

namespace App\Enums;

/**
 * Shared helpers for backed enums that expose a Turkish label().
 */
trait HasOptions
{
    /** @return array<string, string> value => label */
    public static function options(): array
    {
        return array_combine(
            array_column(self::cases(), 'value'),
            array_map(static fn (self $case) => $case->label(), self::cases()),
        );
    }
}
