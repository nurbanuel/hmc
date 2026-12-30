@if ($paginator->hasPages())
    <nav class="mt-10 flex items-center justify-center gap-2" aria-label="Sayfalama">
        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="px-2 text-ink/50">{{ $element }}</span>
            @else
                @foreach ($element as $page => $url)
                    <a href="{{ $url }}" @if ($page === $paginator->currentPage()) aria-current="page" @endif
                       class="grid size-10 place-items-center rounded-lg text-[15px] font-medium transition {{ $page === $paginator->currentPage() ? 'bg-deep text-white' : 'border border-slate-200 text-navy hover:border-brand-500 hover:text-brand-600' }}">{{ $page }}</a>
                @endforeach
            @endif
        @endforeach
    </nav>
@endif
