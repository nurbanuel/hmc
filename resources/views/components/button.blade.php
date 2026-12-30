@props(['slug', 'icon' => null, 'iconAfter' => null])
{{-- Renders a panel-managed button by its slug; renders nothing when the button is hidden. --}}
@if ($button = $site->button($slug))
    <a href="{{ url($button->url) }}" @if ($button->new_tab) target="_blank" rel="noopener" @endif {{ $attributes }}>
        @if ($icon)<x-icon :name="$icon" class="size-[18px]" />@endif
        {{ $button->label }}
        @if ($iconAfter)<x-icon :name="$iconAfter" class="size-4" />@endif
    </a>
@endif
