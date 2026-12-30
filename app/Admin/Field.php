<?php

namespace App\Admin;

use App\Rules\SafeUrl;
use Illuminate\Validation\Rule;

/**
 * Describes one editable field of an admin module.
 */
final class Field
{
    public bool $required = false;

    public bool $wide = false;

    public string $help = '';

    public array $rules = [];

    public array $options = [];

    public ?string $slugFrom = null;

    private function __construct(public readonly string $name, public readonly string $label, public readonly string $type) {}

    public static function text(string $name, string $label, int $max = 255): self
    {
        return (new self($name, $label, 'text'))->rules('string', "max:{$max}");
    }

    public static function textarea(string $name, string $label, int $max = 3000): self
    {
        return (new self($name, $label, 'textarea'))->rules('string', "max:{$max}")->wide();
    }

    /** Long text with the safe formatting syntax (##, -, **). */
    public static function content(string $name, string $label): self
    {
        return (new self($name, $label, 'content'))->rules('string', 'max:60000')->wide();
    }

    public static function email(string $name, string $label): self
    {
        return (new self($name, $label, 'email'))->rules('email', 'max:190');
    }

    public static function link(string $name, string $label): self
    {
        return (new self($name, $label, 'text'))->rules('max:255', new SafeUrl);
    }

    public static function externalUrl(string $name, string $label): self
    {
        return (new self($name, $label, 'url'))->rules('max:500', new SafeUrl(httpsOnly: true));
    }

    public static function number(string $name, string $label, int $min = 0, int $max = 100000): self
    {
        return (new self($name, $label, 'number'))->rules('integer', "between:{$min},{$max}");
    }

    public static function date(string $name, string $label): self
    {
        return (new self($name, $label, 'date'))->rules('date');
    }

    public static function datetime(string $name, string $label): self
    {
        return (new self($name, $label, 'datetime-local'))->rules('date');
    }

    public static function toggle(string $name, string $label): self
    {
        return new self($name, $label, 'toggle');
    }

    public static function readonly(string $name, string $label): self
    {
        return (new self($name, $label, 'readonly'))->wide();
    }

    /** Raster image upload (SVG and other vector formats are rejected). */
    public static function image(string $name, string $label): self
    {
        return (new self($name, $label, 'image'))
            ->rules('image', 'mimes:'.config('hmc.images.mimes'), 'max:'.config('hmc.images.max_kb'));
    }

    /** @param array<string|int, string> $options value => label */
    public static function select(string $name, string $label, array $options): self
    {
        $field = (new self($name, $label, 'select'))->rules(Rule::in(array_map('strval', array_keys($options))));
        $field->options = $options;

        return $field;
    }

    public static function slug(string $name, string $label, string $from): self
    {
        $field = (new self($name, $label, 'slug'))->rules('alpha_dash:ascii', 'max:200');
        $field->slugFrom = $from;

        return $field->help('Boş bırakırsanız başlıktan otomatik oluşturulur.');
    }

    /** Value => label map used to display a readonly value. */
    public function choices(array $options): self
    {
        $this->options = $options;

        return $this;
    }

    public function required(): self
    {
        $this->required = true;

        return $this;
    }

    public function help(string $help): self
    {
        $this->help = $help;

        return $this;
    }

    public function rules(mixed ...$rules): self
    {
        array_push($this->rules, ...$rules);

        return $this;
    }

    public function wide(): self
    {
        $this->wide = true;

        return $this;
    }

    public function isEditable(): bool
    {
        return $this->type !== 'readonly';
    }
}
