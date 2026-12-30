@props(['name'])
{{-- Small interface glyphs (navigation chrome). Content icons are uploaded images managed from the panel. --}}
<svg {{ $attributes->merge(['class' => 'size-5']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @switch($name)
        @case('user')<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-7 8-7s8 3 8 7"/>@break
        @case('menu')<path d="M3 6h18M3 12h18M3 18h18"/>@break
        @case('close')<path d="M6 6l12 12M18 6L6 18"/>@break
        @case('arrow-right')<path d="M5 12h14M13 6l6 6-6 6"/>@break
        @case('chevron-right')<path d="M9 6l6 6-6 6"/>@break
        @case('check')<path d="M5 13l4 4L19 7"/>@break
        @case('alert')<circle cx="12" cy="12" r="9"/><path d="M12 8v5M12 16h.01"/>@break
    @endswitch
</svg>
