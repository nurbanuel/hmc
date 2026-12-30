@props([
    'name',
    'label',
    'type' => 'text',
    'options' => [],
    'value' => null,
    'required' => false,
    'placeholder' => null,
    'rows' => 5,
])
@php
    $id = 'f-'.$name;
    $current = $type === 'password' ? '' : old($name, $value instanceof \BackedEnum ? $value->value : $value);
    $invalid = $errors->has($name);
    $inputAttributes = $attributes->class(['field-input', 'border-red-400' => $invalid])->merge([
        'id' => $id,
        'name' => $name,
        'required' => $required,
        'aria-invalid' => $invalid ? 'true' : null,
        'aria-describedby' => $invalid ? $id.'-error' : null,
    ]);
@endphp
<div>
    <label for="{{ $id }}" class="field-label">{{ $label }}@if ($required) <span class="text-brand-600">*</span>@endif</label>
    @if ($type === 'textarea')
        <textarea {{ $inputAttributes }} rows="{{ $rows }}" placeholder="{{ $placeholder }}">{{ $current }}</textarea>
    @elseif ($type === 'select')
        <select {{ $inputAttributes }}>
            <option value="">{{ $placeholder ?? 'Seçiniz' }}</option>
            @foreach ($options as $optionValue => $optionLabel)
                <option value="{{ $optionValue }}" @selected((string) $optionValue === (string) $current)>{{ $optionLabel }}</option>
            @endforeach
        </select>
    @else
        <input type="{{ $type }}" value="{{ $current }}" placeholder="{{ $placeholder }}" {{ $inputAttributes }}>
    @endif
    @error($name)<p id="{{ $id }}-error" class="field-error">{{ $message }}</p>@enderror
</div>
