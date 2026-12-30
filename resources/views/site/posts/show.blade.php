@extends('layouts.site')
@section('title', $post->title)
@section('description', $post->excerpt)

@section('content')
    <x-page-hero :title="$post->title" :crumbs="[($site->section('page_notes')->title ?: 'Notlar') => route('posts.index'), $post->title => null]" />

    <section class="container-x py-12 lg:py-16">
        <div class="grid gap-12 lg:grid-cols-[1fr_320px]">
            <article>
                <p class="flex flex-wrap items-center gap-3 text-sm text-ink/60">
                    @if ($post->category)<span class="rounded-full bg-brand-50 px-3 py-1 font-medium text-brand-700">{{ $post->category }}</span>@endif
                    <time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->translatedFormat('j F Y') }}</time>
                </p>
                @if ($post->image)
                    <img src="{{ media_url($post->image) }}" alt="{{ $post->title }}" class="mt-6 aspect-[16/9] w-full rounded-2xl object-cover shadow-md">
                @endif
                <div class="prose-hmc mt-8">{!! $site->markdown($post->content) !!}</div>
                <a href="{{ route('posts.index') }}" class="btn-outline mt-10">← Tüm yazılar</a>
            </article>

            @if ($others->isNotEmpty())
                <aside class="lg:sticky lg:top-28 lg:self-start">
                    <h2 class="text-lg font-semibold text-navy">Diğer Notlar</h2>
                    <span class="bar mt-2"></span>
                    <div class="mt-5 space-y-5">
                        @foreach ($others as $other)
                            <a href="{{ route('posts.show', $other->slug) }}" class="group flex gap-4">
                                @if ($other->image)<img src="{{ media_url($other->image) }}" alt="" class="h-20 w-28 shrink-0 rounded-lg object-cover">@endif
                                <span>
                                    <span class="block leading-snug font-semibold text-navy group-hover:text-brand-600">{{ $other->title }}</span>
                                    <span class="mt-1 block text-sm text-ink/60">{{ $other->published_at->translatedFormat('j F Y') }}</span>
                                </span>
                            </a>
                        @endforeach
                    </div>
                </aside>
            @endif
        </div>
    </section>

    <x-cta />
@endsection
