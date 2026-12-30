@extends('layouts.site')

@section('content')
    @php
        $hero = $site->section('hero');
        $monitoring = $site->section('monitoring');
        $regulation = $site->section('regulation');
    @endphp

    @if ($site->visible('hero'))
        <section class="relative overflow-hidden bg-mist">
            @if ($hero->image)
                <img src="{{ media_url($hero->image) }}" alt="" class="absolute inset-y-0 right-0 h-full w-[78%] object-cover object-left lg:w-[58%]">
                <div class="absolute inset-0 bg-linear-to-r from-mist from-35% via-mist/80 via-55% to-mist/0 lg:from-40% lg:via-mist/60" aria-hidden="true"></div>
            @endif
            <div class="container-x relative py-10 sm:py-14 lg:py-16">
                <div class="max-w-[620px]">
                    <span class="bar w-14"></span>
                    <h1 class="mt-4 text-[34px] leading-[1.1] font-bold tracking-tight text-deep sm:text-5xl">{{ $hero->title }}</h1>
                    @if ($hero->subtitle)<p class="mt-3 text-[19px] leading-snug text-navy sm:text-[21px]">{{ $hero->subtitle }}</p>@endif
                    @if ($hero->body)<p class="mt-3 max-w-[560px] text-[16px] leading-relaxed text-ink sm:text-[17px]">{{ $hero->body }}</p>@endif
                    <div class="mt-7 flex flex-col items-stretch gap-4 max-sm:w-[220px] sm:flex-row sm:items-center">
                        <x-button slug="hero_primary" class="btn-primary sm:min-w-[150px]" />
                        <x-button slug="hero_secondary" class="btn-outline" />
                    </div>
                </div>
            </div>
        </section>
    @endif

    @if ($site->visible('monitoring') || $site->visible('regulation'))
        <section class="container-x grid gap-4 py-5 lg:grid-cols-2 lg:py-6">
            @if ($site->visible('monitoring'))
                <article class="grid grid-cols-[auto_auto_1fr] items-center gap-x-4 gap-y-4 rounded-lg bg-deep px-6 py-6 text-white shadow-lg shadow-deep/20 sm:gap-x-5 sm:px-8 lg:gap-x-7 lg:px-9">
                    @if ($monitoring->icon)<img src="{{ media_url($monitoring->icon) }}" alt="" class="h-11 w-auto lg:h-12">@endif
                    <span class="h-14 w-px bg-white/50" aria-hidden="true"></span>
                    <div>
                        <h2 class="text-[20px] leading-tight font-semibold sm:text-2xl">{{ $monitoring->title }}</h2>
                        <p class="mt-1 text-[15px] text-white/85">{{ $monitoring->body }}</p>
                    </div>
                    <div class="col-span-3 flex justify-center lg:col-span-1 lg:col-start-3 lg:-mt-1 lg:justify-start">
                        <x-button slug="monitoring_login" class="btn-light min-w-[148px] max-lg:min-w-[190px]" />
                    </div>
                </article>
            @endif

            @if ($site->visible('regulation'))
                <article class="grid grid-cols-[auto_auto_1fr] items-center gap-x-4 gap-y-4 rounded-lg border border-brand-100 bg-brand-50 px-6 py-6 sm:gap-x-5 sm:px-8 lg:gap-x-7 lg:px-9">
                    @if ($regulation->icon)<img src="{{ media_url($regulation->icon) }}" alt="" class="h-12 w-auto">@endif
                    <span class="h-14 w-0.5 bg-navy/80" aria-hidden="true"></span>
                    <div>
                        <h2 class="text-[20px] leading-tight font-semibold text-navy sm:text-2xl">{{ $regulation->title }}</h2>
                        <p class="mt-1 text-[15px] text-ink">{{ $regulation->body }}</p>
                    </div>
                    <div class="col-span-3 flex flex-wrap justify-center gap-3 sm:gap-4 lg:col-span-1 lg:col-start-3 lg:-mt-1 lg:justify-start">
                        <x-button slug="regulation_go" class="btn-primary min-w-[128px]" />
                        <x-button slug="regulation_subscribe" class="btn-outline min-w-[140px]" />
                    </div>
                </article>
            @endif
        </section>
    @endif

    @if ($site->visible('services') && $services->isNotEmpty())
        <section class="container-x py-8 lg:py-10" aria-labelledby="hizmetler-baslik">
            <h2 id="hizmetler-baslik" class="section-title">{{ $site->section('services')->title }}</h2>
            <span class="bar mt-2"></span>
            <div class="mt-5 divide-y divide-slate-200 lg:mt-8 lg:grid lg:grid-cols-3 lg:divide-x lg:divide-y-0">
                @foreach ($services as $service)
                    <a href="{{ route('services.show', $service->slug) }}"
                       class="group grid grid-cols-[56px_1fr] gap-x-4 py-4 lg:grid-cols-[auto_1fr] lg:items-center lg:gap-x-3 lg:px-8 lg:py-0 lg:first:pl-0 lg:last:pr-0">
                        <img src="{{ media_url($service->icon) }}" alt="" class="row-span-2 h-10 w-auto self-center justify-self-center lg:row-span-1 lg:justify-self-start">
                        <h3 class="border-l border-slate-300 pl-4 text-[19px] font-semibold text-navy transition group-hover:text-brand-600 lg:border-0 lg:pl-0 lg:text-[22px]">{{ $service->title }}</h3>
                        <p class="border-l border-slate-300 pt-1 pl-4 text-[14.5px] leading-snug text-ink lg:col-span-2 lg:border-0 lg:pt-4 lg:pl-0 lg:text-[15px]">{{ $service->summary }}</p>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    @if ($site->visible('process') && $steps->isNotEmpty())
        <section class="bg-mist py-8 lg:py-12" aria-labelledby="surec-baslik">
            <div class="container-x">
                <h2 id="surec-baslik" class="section-title">{{ $site->section('process')->title }}</h2>
                <div class="relative mt-6 grid grid-cols-2 lg:mt-8 lg:grid-cols-4">
                    <span class="absolute top-9 right-[12.5%] left-[12.5%] hidden h-0.5 bg-brand-400 lg:block" aria-hidden="true"></span>
                    @foreach ($steps as $step)
                        <a href="{{ route('process') }}#adim-{{ $loop->iteration }}" @class([
                            'group relative flex gap-2.5 border-slate-300 py-4 pr-2 odd:border-r even:pl-4 lg:flex-col lg:items-center lg:px-4 lg:py-0 lg:text-center lg:odd:border-r-0 lg:even:pl-4',
                            'border-b lg:border-b-0' => $loop->index < 2,
                        ])>
                            <span class="shrink-0 rounded-full bg-mist lg:px-3"><img src="{{ media_url($step->icon) }}" alt="" class="size-9 rounded-full lg:size-[72px]"></span>
                            <span>
                                <span class="block text-[17px] font-semibold text-navy transition group-hover:text-brand-600 lg:mt-3 lg:text-[21px]">{{ $step->title }}</span>
                                <span class="mt-1 block text-[13px] leading-snug text-ink lg:text-[14.5px]">{{ $step->description }}</span>
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($site->visible('notes') && $posts->isNotEmpty())
        <section class="container-x py-8 lg:py-12" aria-labelledby="notlar-baslik">
            <div class="flex items-end justify-between gap-4">
                <div>
                    <h2 id="notlar-baslik" class="section-title">{{ $site->section('notes')->title }}</h2>
                    <span class="bar mt-2"></span>
                </div>
                <x-button slug="notes_all" icon-after="arrow-right" class="inline-flex shrink-0 items-center gap-2 pb-1 text-[15px] font-medium whitespace-nowrap text-brand-600 underline underline-offset-4 hover:text-brand-700" />
            </div>
            <div class="mt-6 grid gap-6 lg:mt-8 lg:grid-cols-2 lg:gap-0 lg:divide-x lg:divide-slate-200">
                @foreach ($posts as $post)
                    <a href="{{ route('posts.show', $post->slug) }}" class="group flex gap-4 lg:gap-5 lg:px-6 lg:first:pl-0 lg:last:pr-0">
                        <img src="{{ media_url($post->image) }}" alt="{{ $post->title }}" loading="lazy"
                             class="h-[110px] w-[150px] shrink-0 rounded-lg object-cover shadow-md transition duration-300 group-hover:shadow-lg sm:h-[150px] sm:w-[225px]">
                        <div class="border-l border-slate-300 pl-4 lg:border-0 lg:pl-0">
                            <h3 class="text-[18px] leading-tight font-bold text-navy transition group-hover:text-brand-600 lg:text-[21px]">{{ $post->title }}</h3>
                            <p class="mt-2 line-clamp-4 text-[13.5px] leading-snug text-ink lg:text-[14.5px]">{{ $post->excerpt }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif
@endsection
