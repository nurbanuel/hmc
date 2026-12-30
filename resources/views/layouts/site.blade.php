@php
    $topbar = $site->section('topbar');
    $header = $site->section('header');
    $logo = media_url($header->image, media_url('defaults/logo.png'));
    $member = $site->member();
@endphp
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ trim($__env->yieldContent('title')) ? $__env->yieldContent('title').' | ' : '' }}{{ $site->setting('site_title') }}</title>
    <meta name="description" content="{{ $__env->yieldContent('description', $site->setting('meta_description')) }}">
    @if ($site->setting('favicon'))<link rel="icon" href="{{ media_url($site->setting('favicon')) }}">@endif
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white font-sans text-ink">
<a href="#icerik" class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-50 focus:rounded focus:bg-white focus:px-4 focus:py-2">İçeriğe geç</a>

@if ($site->visible('topbar'))
    <div class="bg-deep text-[13px] text-white sm:text-sm">
        <div class="container-x flex h-9 items-center justify-between">
            <p class="truncate">
                <a href="{{ route('home') }}" class="font-semibold">{{ $topbar->title }}</a>
                @if ($topbar->subtitle)<span class="mx-2 text-white/60">|</span><span class="text-white/90">{{ $topbar->subtitle }}</span>@endif
            </p>
            <div class="hidden lg:flex">
                @if ($member)
                    <a href="{{ route('member.dashboard') }}" class="inline-flex items-center gap-1.5 transition hover:text-brand-300"><x-icon name="user" class="size-[18px]" /> Danışmanlık İzleme</a>
                @else
                    <x-button slug="topbar_login" icon="user" class="inline-flex items-center gap-1.5 transition hover:text-brand-300" />
                @endif
            </div>
        </div>
    </div>
@endif

<header class="sticky top-0 z-40 border-b border-slate-100 bg-white/95 backdrop-blur">
    <div class="container-x flex h-16 items-center gap-7 lg:h-[76px]">
        <a href="{{ route('home') }}" class="shrink-0" aria-label="{{ $header->title ?: 'Ana sayfa' }}">
            <img src="{{ $logo }}" alt="{{ $header->title }}" class="h-9 w-auto lg:h-12">
        </a>
        <span class="hidden h-10 w-0.5 bg-navy/80 lg:block" aria-hidden="true"></span>
        <nav class="hidden flex-1 items-center gap-x-9 lg:flex" aria-label="Ana menü">
            @foreach ($site->menu('header') as $item)
                <a href="{{ url($item->url) }}" @if ($item->new_tab) target="_blank" rel="noopener" @endif
                   @class([
                       'relative py-2 text-[15px] transition hover:text-brand-600',
                       'font-medium text-brand-600 after:absolute after:inset-x-0 after:-bottom-px after:h-0.5 after:rounded after:bg-brand-500' => $site->isCurrent($item->url),
                       'text-navy' => ! $site->isCurrent($item->url),
                   ])>{{ $item->label }}</a>
            @endforeach
        </nav>
        <div class="ml-auto flex items-center gap-5 lg:hidden">
            @if ($member)
                <a href="{{ route('member.dashboard') }}" class="inline-flex items-center gap-1.5 text-[15px] text-navy"><x-icon name="user" class="size-[18px]" /> Panelim</a>
            @else
                <x-button slug="header_login" icon="user" class="inline-flex items-center gap-1.5 text-[15px] text-navy" />
            @endif
            <button type="button" class="inline-flex items-center gap-2 text-[15px] text-navy" data-toggle="mobil-menu" aria-controls="mobil-menu" aria-expanded="false">
                <x-icon name="menu" class="size-6" /> {{ $header->subtitle ?: 'Menü' }}
            </button>
        </div>
    </div>
</header>

<div id="mobil-menu" class="fixed inset-0 z-50 hidden lg:hidden" role="dialog" aria-modal="true" aria-label="Menü">
    <div class="absolute inset-0 bg-navy/40 backdrop-blur-sm" data-close></div>
    <div class="absolute inset-y-0 right-0 flex w-[86%] max-w-sm flex-col bg-white shadow-2xl">
        <div class="flex h-16 items-center justify-between border-b border-slate-100 px-5">
            <img src="{{ $logo }}" alt="" class="h-8 w-auto">
            <button type="button" class="rounded-md p-2 text-navy hover:bg-mist" data-close aria-label="Menüyü kapat"><x-icon name="close" class="size-6" /></button>
        </div>
        <nav class="flex-1 overflow-y-auto px-3 py-4" aria-label="Mobil menü">
            @foreach ($site->menu('header') as $item)
                <a href="{{ url($item->url) }}" @class([
                    'flex items-center justify-between rounded-lg px-3 py-3 text-[17px]',
                    'bg-brand-50 font-medium text-deep' => $site->isCurrent($item->url),
                    'text-navy hover:bg-mist' => ! $site->isCurrent($item->url),
                ])>{{ $item->label }} <x-icon name="chevron-right" class="size-4 text-brand-500" /></a>
            @endforeach
        </nav>
        <div class="grid gap-3 border-t border-slate-100 p-5">
            <x-button slug="hero_primary" class="btn-primary w-full" />
            @if ($member)
                <a href="{{ route('member.dashboard') }}" class="btn-outline w-full">Danışmanlık İzleme</a>
            @else
                <x-button slug="header_login" class="btn-outline w-full" />
            @endif
        </div>
    </div>
</div>

<main id="icerik">@yield('content')</main>

@if ($site->visible('footer'))
    <footer class="bg-deep text-white">
        <div class="container-x flex flex-col items-center gap-3 py-5 text-center lg:flex-row lg:justify-between lg:py-6 lg:text-left">
            <p class="font-semibold">{{ $site->section('footer')->title }}</p>
            <nav class="flex flex-wrap items-center justify-center text-sm" aria-label="Alt menü">
                @foreach ($site->menu('footer') as $item)
                    @unless ($loop->first)<span class="mx-4 text-white/50 lg:mx-6" aria-hidden="true">|</span>@endunless
                    <a href="{{ url($item->url) }}" class="transition hover:text-brand-300">{{ $item->label }}</a>
                @endforeach
            </nav>
        </div>
    </footer>
@endif
</body>
</html>
