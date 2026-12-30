@props(['resource', 'record', 'column', 'field' => null])
@php
    $value = $record->getAttribute($column);
    $badges = [
        'new' => 'bg-brand-50 text-brand-700', 'pending' => 'bg-amber-50 text-amber-700', 'in_progress' => 'bg-sky-50 text-sky-700',
        'active' => 'bg-emerald-50 text-emerald-700', 'completed' => 'bg-emerald-50 text-emerald-700', 'closed' => 'bg-slate-100 text-slate-600',
        'passive' => 'bg-slate-100 text-slate-600', 'planning' => 'bg-slate-100 text-slate-700', 'on_hold' => 'bg-amber-50 text-amber-700',
    ];
    $pill = 'rounded-full px-2.5 py-0.5 text-xs font-medium whitespace-nowrap';
@endphp
@if ($column === 'is_active')
    <span class="{{ $pill }} {{ $value ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">{{ $value ? 'Yayında' : 'Gizli' }}</span>
@elseif ($column === 'is_read')
    <span class="{{ $pill }} {{ $value ? 'bg-slate-100 text-slate-600' : 'bg-brand-50 text-brand-700' }}">{{ $value ? 'Okundu' : 'Yeni' }}</span>
@elseif ($field?->type === 'image')
    @if ($value)<img src="{{ media_url($value) }}" alt="" class="h-10 w-auto max-w-[80px] rounded object-contain">@else—@endif
@elseif ($value instanceof \BackedEnum && isset($badges[$value->value]))
    <span class="{{ $pill }} {{ $badges[$value->value] }}">{{ $resource->display($record, $column) }}</span>
@else
    {{ Str::limit($resource->display($record, $column, $field?->options ?? []), 70) }}
@endif
