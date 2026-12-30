<?php

namespace App\Admin\Resources;

use App\Admin\Resource;
use Illuminate\Database\Eloquent\Model;

/**
 * Base for form submissions: cannot be created, marked read when opened.
 */
abstract class InboxResource extends Resource
{
    public function group(): string
    {
        return 'Gelen Kutusu';
    }

    public function canCreate(): bool
    {
        return false;
    }

    public function badge(): int
    {
        return $this->model()::where('is_read', false)->count();
    }

    public function opened(Model $record): void
    {
        if (! $record->is_read) {
            $record->forceFill(['is_read' => true])->save();
        }
    }
}
