<?php

namespace App\Admin;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Turns a submitted admin form into validated, storable attributes and manages uploaded images.
 */
final class FormHandler
{
    /**
     * @param  Field[]  $fields
     * @param  Model|null  $record  record being saved; scopes slug uniqueness
     * @param  array<string, mixed>|null  $current  stored values (defaults to the record's attributes)
     * @return array<string, mixed>
     */
    public function handle(Request $request, array $fields, ?Model $record = null, ?array $current = null): array
    {
        $current ??= $record?->exists ? $record->getAttributes() : [];
        $fields = array_filter($fields, fn (Field $field) => $field->isEditable());
        $this->prepare($request, $fields);
        $request->validate($this->rules($fields, $record, $current), [], $this->attributes($fields));

        $data = [];
        foreach ($fields as $field) {
            if ($field->type === 'image') {
                if ($request->hasFile($field->name)) {
                    $data[$field->name] = $request->file($field->name)->store(config('hmc.images.directory'), 'public');
                } elseif (! $field->required && $request->boolean($field->name.'_remove')) {
                    $data[$field->name] = null;
                }

                continue;
            }

            $value = $request->input($field->name);
            $data[$field->name] = match ($field->type) {
                'toggle' => $request->boolean($field->name),
                'datetime-local', 'date' => $value ? Carbon::parse($value) : null,
                'number' => $value === null ? null : (int) $value,
                'select' => $value === null ? null : $value,
                default => (string) $value,
            };
        }

        return $data;
    }

    /** Deletes uploaded files that are no longer referenced after a save or delete. */
    public function cleanup(array $fields, array $before, array $after = []): void
    {
        foreach ($fields as $field) {
            $old = $before[$field->name] ?? null;
            if ($field->type === 'image' && $old && ($after[$field->name] ?? null) !== $old && str_starts_with($old, config('hmc.images.directory').'/')) {
                Storage::disk('public')->delete($old);
            }
        }
    }

    /** Fills empty slugs from their source field so they can be validated. */
    private function prepare(Request $request, array $fields): void
    {
        foreach ($fields as $field) {
            if ($field->type === 'slug') {
                $source = $request->filled($field->name) ? $request->input($field->name) : $request->input((string) $field->slugFrom);
                $request->merge([$field->name => Str::slug((string) $source)]);
            }
        }
    }

    private function rules(array $fields, ?Model $record, array $current): array
    {
        $rules = [];
        foreach ($fields as $field) {
            $base = match (true) {
                $field->type === 'toggle' => ['boolean'],
                $field->type === 'image' => [$field->required && empty($current[$field->name]) ? 'required' : 'nullable'],
                $field->type === 'slug' => ['required', Rule::unique($record->getTable(), $field->name)->ignore($record->getKey())],
                default => [$field->required ? 'required' : 'nullable'],
            };
            $rules[$field->name] = [...$base, ...$field->rules];
        }

        return $rules;
    }

    private function attributes(array $fields): array
    {
        return collect($fields)->mapWithKeys(fn (Field $field) => [$field->name => mb_strtolower($field->label)])->all();
    }
}
