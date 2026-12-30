@extends('layouts.site')
@section('title', $service->title)
@section('description', $service->summary)

@section('content')
    <x-page-hero :title="$service->title" :body="$service->summary"
                 :crumbs="[($site->section('page_services')->title ?: 'Hizmetler') => route('services.index'), $service->title => null]" />

    <section class="container-x grid gap-10 py-12 lg:grid-cols-[1fr_340px] lg:gap-14 lg:py-16">
        <article class="prose-hmc">{!! $site->markdown($service->content) !!}</article>

        <aside class="space-y-5 lg:sticky lg:top-28 lg:self-start">
            <div class="rounded-xl bg-deep p-6 text-white">
                <img src="{{ media_url($service->icon) }}" alt="" class="h-12 w-auto rounded bg-white p-1.5">
                <h2 class="mt-4 text-xl font-semibold">Bu hizmet için teklif alın</h2>
                <p class="mt-2 text-[15px] text-white/80">İhtiyacınızı paylaşın, uzmanlarımız size özel bir çalışma planı hazırlasın.</p>
                <a href="{{ route('service-requests.create', ['hizmet' => $service->slug]) }}" class="btn-primary mt-5 w-full">{{ $site->button('cta_primary')?->label ?? 'Talep Oluştur' }}</a>
            </div>
            <nav class="card p-3" aria-label="Diğer hizmetler">
                <p class="px-3 pt-2 pb-1 text-sm font-medium tracking-wide text-ink/60 uppercase">Hizmetlerimiz</p>
                @foreach ($services as $item)
                    <a href="{{ route('services.show', $item->slug) }}" @class([
                        'flex items-center gap-3 rounded-lg px-3 py-2.5 transition',
                        'bg-brand-50 font-semibold text-deep' => $item->is($service),
                        'text-navy hover:bg-mist' => ! $item->is($service),
                    ])>
                        <img src="{{ media_url($item->icon) }}" alt="" class="h-6 w-auto"> {{ $item->title }}
                    </a>
                @endforeach
            </nav>
        </aside>
    </section>

    <x-cta />
@endsection
