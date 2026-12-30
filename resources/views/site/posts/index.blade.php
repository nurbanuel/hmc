@extends('layouts.site')
@php($section = $site->section('page_notes'))
@section('title', $section->title)

@section('content')
    <x-page-hero :title="$section->title" :subtitle="$section->subtitle" :body="$section->body" :image="$section->image" :crumbs="[$section->title => null]" />

    <section class="container-x py-12 lg:py-16">
        @if ($posts->isEmpty())
            <p class="card p-8 text-center text-ink/70">Henüz yayınlanmış bir yazı bulunmuyor.</p>
        @endif
        <div class="grid gap-7 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($posts as $post)
                <a href="{{ route('posts.show', $post->slug) }}" class="card group flex flex-col overflow-hidden transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-navy/10">
                    <div class="aspect-[3/2] overflow-hidden bg-mist">
                        @if ($post->image)<img src="{{ media_url($post->image) }}" alt="" loading="lazy" class="size-full object-cover transition duration-500 group-hover:scale-105">@endif
                    </div>
                    <div class="flex flex-1 flex-col p-6">
                        <p class="flex items-center gap-2 text-sm text-ink/60">
                            @if ($post->category)<span class="rounded-full bg-brand-50 px-2.5 py-0.5 font-medium text-brand-700">{{ $post->category }}</span>@endif
                            <time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->translatedFormat('j F Y') }}</time>
                        </p>
                        <h2 class="mt-3 text-xl leading-snug font-bold text-navy group-hover:text-brand-600">{{ $post->title }}</h2>
                        <p class="mt-2 line-clamp-3 flex-1 text-[15px] text-ink">{{ $post->excerpt }}</p>
                        <span class="mt-5 text-[15px] font-semibold text-brand-600">Devamını oku →</span>
                    </div>
                </a>
            @endforeach
        </div>
        {{ $posts->links() }}
    </section>
@endsection
