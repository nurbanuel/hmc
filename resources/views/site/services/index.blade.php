@extends('layouts.site')
@php($section = $site->section('page_services'))
@section('title', $section->title)

@section('content')
    <x-page-hero :title="$section->title" :subtitle="$section->subtitle" :body="$section->body" :image="$section->image" :crumbs="[$section->title => null]" />

    <section class="container-x py-12 lg:py-16">
        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($services as $service)
                <a href="{{ route('services.show', $service->slug) }}" class="card group flex flex-col p-7 transition duration-300 hover:-translate-y-1 hover:border-brand-300 hover:shadow-xl hover:shadow-brand-500/10">
                    <div class="flex items-center justify-between">
                        <span class="grid size-16 place-items-center rounded-xl bg-brand-50 transition group-hover:bg-brand-100">
                            <img src="{{ media_url($service->icon) }}" alt="" class="h-9 w-auto">
                        </span>
                        <span class="text-4xl font-bold text-slate-100 transition group-hover:text-brand-100">{{ sprintf('%02d', $loop->iteration) }}</span>
                    </div>
                    <h2 class="mt-6 text-[22px] font-semibold text-navy">{{ $service->title }}</h2>
                    <p class="mt-3 flex-1 text-[15px] leading-relaxed text-ink">{{ $service->summary }}</p>
                    <span class="mt-6 inline-flex items-center gap-2 text-[15px] font-semibold text-brand-600">
                        Detaylı bilgi <x-icon name="arrow-right" class="size-4 transition group-hover:translate-x-1" />
                    </span>
                </a>
            @endforeach
        </div>
    </section>

    <x-cta />
@endsection
