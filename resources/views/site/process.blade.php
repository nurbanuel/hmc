@extends('layouts.site')
@php($section = $site->section('page_process'))
@section('title', $section->title)

@section('content')
    <x-page-hero :title="$section->title" :subtitle="$section->subtitle" :body="$section->body" :image="$section->image" :crumbs="[$section->title => null]" />

    <section class="container-x py-12 lg:py-16">
        <ol class="relative space-y-6 before:absolute before:top-4 before:bottom-4 before:left-[35px] before:w-0.5 before:bg-brand-100 lg:before:left-[47px]">
            @foreach ($steps as $step)
                <li id="adim-{{ $loop->iteration }}" class="relative grid scroll-mt-28 grid-cols-[72px_1fr] gap-5 lg:grid-cols-[96px_1fr] lg:gap-8">
                    <span class="relative z-10 grid size-[72px] place-items-center rounded-full bg-white shadow-md ring-4 ring-white lg:size-24">
                        <img src="{{ media_url($step->icon) }}" alt="" class="size-14 rounded-full lg:size-[72px]">
                    </span>
                    <div class="card p-6 lg:p-8">
                        <p class="text-sm font-semibold tracking-wider text-brand-600 uppercase">{{ sprintf('%02d', $loop->iteration) }}. Adım</p>
                        <h2 class="mt-1 text-2xl font-semibold text-navy">{{ $step->title }}</h2>
                        <p class="mt-2 text-[17px] text-ink">{{ $step->description }}</p>
                        @if ($step->detail)<p class="mt-3 text-[15px] leading-relaxed text-ink/80">{{ $step->detail }}</p>@endif
                    </div>
                </li>
            @endforeach
        </ol>
    </section>

    <x-cta />
@endsection
