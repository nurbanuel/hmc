@props(['title', 'subtitle' => null, 'body' => null, 'image' => null, 'crumbs' => []])
@php($background = $image ?: $site->section('hero')->image)
<section class="relative overflow-hidden bg-mist">
    @if ($background)
        <img src="{{ media_url($background) }}" alt="" class="absolute inset-y-0 right-0 h-full w-[70%] object-cover object-left opacity-70 lg:w-1/2">
        <div class="absolute inset-0 bg-linear-to-r from-mist from-40% to-mist/10" aria-hidden="true"></div>
    @endif
    <div class="container-x relative py-10 lg:py-14">
        <nav aria-label="Sayfa yolu" class="mb-5 flex flex-wrap items-center gap-2 text-sm text-ink/70">
            <a href="{{ route('home') }}" class="hover:text-brand-600">Ana Sayfa</a>
            @foreach ($crumbs as $label => $link)
                <span aria-hidden="true">/</span>
                @if ($link)
                    <a href="{{ $link }}" class="hover:text-brand-600">{{ $label }}</a>
                @else
                    <span class="font-medium text-navy" aria-current="page">{{ $label }}</span>
                @endif
            @endforeach
        </nav>
        <div class="max-w-2xl">
            <span class="bar w-14"></span>
            <h1 class="mt-4 text-[32px] leading-tight font-bold tracking-tight text-deep sm:text-[44px]">{{ $title }}</h1>
            @if ($subtitle)<p class="mt-2 text-[19px] text-navy sm:text-xl">{{ $subtitle }}</p>@endif
            @if ($body)<p class="mt-3 text-[16px] leading-relaxed text-ink sm:text-[17px]">{{ $body }}</p>@endif
        </div>
    </div>
</section>
