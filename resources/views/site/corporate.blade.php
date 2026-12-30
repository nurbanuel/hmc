@extends('layouts.site')
@section('title', $page->title)

@section('content')
    <x-page-hero :title="$page->title" :subtitle="$page->subtitle" :crumbs="[$page->title => null]" />

    <section class="container-x grid gap-10 py-12 lg:grid-cols-[1fr_360px] lg:gap-14 lg:py-16">
        <article class="prose-hmc">{!! $site->markdown($page->content) !!}</article>

        <aside class="space-y-5 lg:sticky lg:top-28 lg:self-start">
            @if ($page->image)
                <img src="{{ media_url($page->image) }}" alt="{{ $page->title }}" class="w-full rounded-xl object-cover shadow-md">
            @endif
            <div class="rounded-xl bg-deep p-6 text-white">
                <h2 class="text-xl font-semibold">Uzmanlık Alanlarımız</h2>
                <ul class="mt-4 space-y-3">
                    @foreach ($services as $service)
                        <li>
                            <a href="{{ route('services.show', $service->slug) }}" class="group flex items-center gap-3 rounded-lg bg-white/5 p-3 transition hover:bg-white/10">
                                <span class="grid size-11 shrink-0 place-items-center rounded-lg bg-white"><img src="{{ media_url($service->icon) }}" alt="" class="h-7 w-auto"></span>
                                <span class="font-medium group-hover:text-brand-300">{{ $service->title }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
            <x-contact-card />
        </aside>
    </section>

    <x-cta />
@endsection
