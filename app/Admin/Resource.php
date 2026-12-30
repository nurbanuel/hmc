<?php

namespace App\Admin;

use BackedEnum;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * An admin module. New modules are added by creating a subclass and
 * registering it in ResourceRegistry; no controller or route changes needed.
 */
abstract class Resource
{
    /** @return class-string<Model> */
    abstract public function model(): string;

    /** URL key, e.g. "hizmetler" => /admin/hizmetler */
    abstract public function key(): string;

    abstract public function label(): string;

    abstract public function singular(): string;

    /** Sidebar group name. */
    abstract public function group(): string;

    /** @return Field[] */
    abstract public function fields(?Model $record = null): array;

    /** @return array<string, string> column => heading */
    abstract public function columns(): array;

    public function description(): string
    {
        return '';
    }

    public function query(): Builder
    {
        return $this->model()::query()->latest('id');
    }

    public function canCreate(): bool
    {
        return true;
    }

    public function canDelete(): bool
    {
        return true;
    }

    /** Inbox style modules show records without a save button. */
    public function isReadonly(): bool
    {
        return false;
    }

    /** Text shown as the record's name in headings. */
    public function title(Model $record): string
    {
        return (string) ($record->getAttribute(array_key_first($this->columns())) ?? '#'.$record->getKey());
    }

    /** Count shown as a badge in the sidebar. */
    public function badge(): int
    {
        return 0;
    }

    /** Hook called when a record is opened in the panel. */
    public function opened(Model $record): void {}

    /** Column used by the list search box (null disables search). */
    public function searchColumn(): ?string
    {
        return array_key_first($this->columns());
    }

    /** Plain-text representation of a value for lists and readonly fields. */
    public function display(Model $record, string $column, array $choices = []): string
    {
        $value = $record->getAttribute($column);

        return match (true) {
            $value instanceof BackedEnum => method_exists($value, 'label') ? $value->label() : (string) $value->value,
            $value instanceof CarbonInterface => $value->format(str_ends_with($column, '_date') || $value->isStartOfDay() ? 'd.m.Y' : 'd.m.Y H:i'),
            $value === null || $value === '' => '—',
            default => (string) ($choices[$value] ?? $value),
        };
    }
}
