@props(['field', 'value' => null, 'display' => null])
@php
    $id = 'f-'.$field->name;
    $error = $errors->first($field->name);
    $current = in_array($field->type, ['image', 'readonly'], true) ? $value : old($field->name, $value instanceof \BackedEnum ? $value->value : $value);
    $current = match (true) {
        $current instanceof \Carbon\CarbonInterface => $current->format($field->type === 'date' ? 'Y-m-d' : 'Y-m-d\TH:i'),
        default => $current,
    };
    $inputClass = 'field-input'.($error ? ' border-red-400' : '');
    $wide = $field->wide || in_array($field->type, ['textarea', 'content', 'image'], true);
@endphp
<div @class(['md:col-span-2' => $wide])>
    @if ($field->type === 'toggle')
        <label class="flex cursor-pointer items-center gap-3 rounded-lg border border-slate-200 bg-mist/60 px-4 py-3">
            <input type="hidden" name="{{ $field->name }}" value="0">
            <input type="checkbox" name="{{ $field->name }}" value="1" class="peer sr-only" @checked($current)>
            <span class="relative h-6 w-11 shrink-0 rounded-full bg-slate-300 transition peer-checked:bg-brand-500 peer-focus-visible:ring-2 peer-focus-visible:ring-brand-500 after:absolute after:top-0.5 after:left-0.5 after:size-5 after:rounded-full after:bg-white after:shadow after:transition peer-checked:after:translate-x-5"></span>
            <span class="text-[15px] font-medium text-navy">{{ $field->label }}</span>
        </label>
    @else
        <label for="{{ $id }}" class="field-label">{{ $field->label }}@if ($field->required && $field->isEditable()) <span class="text-brand-600">*</span>@endif</label>

        @switch($field->type)
            @case('readonly')
                <div id="{{ $id }}" class="min-h-[44px] rounded-lg bg-mist px-3.5 py-2.5 text-[15px] whitespace-pre-line text-navy">{{ $display }}</div>
                @break
            @case('textarea')
            @case('content')
                <textarea id="{{ $id }}" name="{{ $field->name }}" rows="{{ $field->type === 'content' ? 14 : 4 }}" @class([$inputClass, 'font-mono text-sm leading-relaxed' => $field->type === 'content'])>{{ $current }}</textarea>
                @if ($field->type === 'content')
                    <p class="mt-1.5 text-xs text-ink/60">Biçimlendirme: <code class="rounded bg-mist px-1">## Başlık</code> · <code class="rounded bg-mist px-1">### Alt başlık</code> · <code class="rounded bg-mist px-1">- madde</code> · <code class="rounded bg-mist px-1">**kalın**</code> · paragraflar arasında boş satır bırakın.</p>
                @endif
                @break
            @case('select')
                <select id="{{ $id }}" name="{{ $field->name }}" class="{{ $inputClass }}">
                    <option value="">Seçiniz</option>
                    @foreach ($field->options as $optionValue => $optionLabel)
                        <option value="{{ $optionValue }}" @selected((string) $optionValue === (string) $current)>{{ $optionLabel }}</option>
                    @endforeach
                </select>
                @break
            @case('image')
                <div class="flex flex-col gap-4 rounded-lg border border-dashed border-slate-300 bg-white p-4 sm:flex-row sm:items-center">
                    <div class="grid h-24 w-36 shrink-0 place-items-center overflow-hidden rounded-lg bg-mist">
                        @if ($current)<img src="{{ media_url($current) }}" alt="" class="max-h-full max-w-full object-contain">@else<span class="text-xs text-ink/50">Görsel yok</span>@endif
                    </div>
                    <div class="min-w-0 flex-1">
                        <input id="{{ $id }}" type="file" name="{{ $field->name }}" accept="image/jpeg,image/png,image/webp,image/gif"
                               class="block w-full text-sm text-ink file:mr-3 file:rounded-md file:border-0 file:bg-deep file:px-4 file:py-2 file:text-sm file:font-medium file:text-white hover:file:bg-deep-dark">
                        <p class="mt-1.5 text-xs text-ink/60">JPG, PNG, WEBP veya GIF · en fazla {{ intdiv(config('hmc.images.max_kb'), 1024) }} MB. SVG kabul edilmez.</p>
                        @if ($current && ! $field->required)
                            <label class="mt-2 inline-flex items-center gap-2 text-sm text-red-600"><input type="checkbox" name="{{ $field->name }}_remove" value="1" class="accent-red-600"> Görseli kaldır</label>
                        @endif
                    </div>
                </div>
                @break
            @default
                <input id="{{ $id }}" type="{{ in_array($field->type, ['slug', 'url'], true) ? ($field->type === 'url' ? 'url' : 'text') : $field->type }}" name="{{ $field->name }}" value="{{ $current }}" class="{{ $inputClass }}">
        @endswitch

        @if ($field->help)<p class="mt-1.5 text-xs text-ink/60">{{ $field->help }}</p>@endif
    @endif
    @if ($error)<p class="field-error">{{ $error }}</p>@endif
</div>
