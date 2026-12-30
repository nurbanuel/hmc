@extends('layouts.site')
@section('title', $page->title)

@section('content')
    <x-page-hero :title="$page->title" :subtitle="$page->subtitle" :crumbs="[$page->title => null]" />

    <section class="container-x py-12 lg:py-16">
        <article class="prose-hmc max-w-3xl">
            @if ($page->image)<img src="{{ media_url($page->image) }}" alt="" class="mb-8 w-full rounded-xl object-cover">@endif
            {!! $site->markdown($page->content) !!}
        </article>
    </section>
@endsection
