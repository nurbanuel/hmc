@php
    $link = fn (bool $active) => $active ? 'bg-white/15 font-medium text-white' : 'text-white/75 hover:bg-white/10 hover:text-white';
    $item = 'flex items-center justify-between rounded-lg px-3 py-2 text-[14.5px] transition';
@endphp
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Yönetim Paneli') | HMC Yönetim</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-mist font-sans text-ink">
<div class="lg:grid lg:min-h-screen lg:grid-cols-[260px_1fr]">
    <aside id="admin-nav" class="fixed inset-y-0 left-0 z-40 hidden w-[260px] flex-col overflow-y-auto bg-deep px-4 py-5 lg:sticky lg:top-0 lg:flex! lg:h-screen">
        <a href="{{ route('admin.dashboard') }}" class="mb-6 flex items-center gap-3 px-2">
            <span class="grid size-10 place-items-center rounded-lg bg-white"><img src="{{ media_url($site->section('header')->image, media_url('defaults/logo.png')) }}" alt="" class="h-6 w-auto"></span>
            <span class="leading-tight text-white"><span class="block font-semibold">HMC Danışmanlık</span><span class="text-xs text-white/60">Yönetim Paneli</span></span>
        </a>
        <nav class="flex-1 space-y-6" aria-label="Yönetim menüsü">
            <div class="space-y-1">
                <a href="{{ route('admin.dashboard') }}" class="{{ $item }} {{ $link(request()->routeIs('admin.dashboard')) }}">Genel Bakış</a>
                <a href="{{ route('admin.settings.edit') }}" class="{{ $item }} {{ $link(request()->routeIs('admin.settings.*')) }}">Site Ayarları</a>
            </div>
            @foreach ($registry->grouped() as $group => $resources)
                <div>
                    <p class="mb-2 px-3 text-xs font-semibold tracking-wider text-white/45 uppercase">{{ $group }}</p>
                    <div class="space-y-1">
                        @foreach ($resources as $module)
                            <a href="{{ route('admin.resources.index', $module->key()) }}" class="{{ $item }} {{ $link(request()->route('resource') === $module->key()) }}">
                                {{ $module->label() }}
                                @if ($badge = $module->badge())<span class="rounded-full bg-brand-500 px-2 py-0.5 text-xs font-semibold text-white">{{ $badge }}</span>@endif
                            </a>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </nav>
        <div class="mt-6 space-y-1 border-t border-white/10 pt-4">
            <a href="{{ route('admin.account.edit') }}" class="{{ $item }} {{ $link(request()->routeIs('admin.account.*')) }}">Hesabım</a>
            <a href="{{ route('home') }}" target="_blank" class="{{ $item }} {{ $link(false) }}">Siteyi görüntüle ↗</a>
            <form method="post" action="{{ route('admin.logout') }}">
                @csrf
                <button class="{{ $item }} {{ $link(false) }} w-full text-left">Çıkış yap</button>
            </form>
        </div>
    </aside>

    <div class="min-w-0">
        <header class="sticky top-0 z-30 flex h-16 items-center justify-between border-b border-slate-200 bg-white/90 px-5 backdrop-blur lg:px-8">
            <button type="button" class="inline-flex items-center gap-2 rounded-lg border border-slate-200 px-3 py-1.5 text-sm font-medium text-navy lg:hidden" data-toggle="admin-nav" aria-controls="admin-nav" aria-expanded="false"><x-icon name="menu" class="size-4" /> Menü</button>
            <p class="hidden text-sm text-ink/60 lg:block">{{ now()->translatedFormat('j F Y, l') }}</p>
            <p class="text-sm text-ink/80">Hoş geldiniz, <span class="font-semibold text-navy">{{ auth('admin')->user()->name }}</span></p>
        </header>
        <main class="px-5 py-8 lg:px-8">
            <x-alert />
            @yield('content')
        </main>
    </div>
</div>
</body>
</html>
