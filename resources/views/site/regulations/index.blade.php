@extends('layouts.site')
@php($section = $site->section('page_regulation'))
@section('title', $section->title)

@section('content')
    <x-page-hero :title="$section->title" :subtitle="$section->subtitle" :body="$section->body" :image="$section->image" :crumbs="[$section->title => null]" />

    <section class="container-x py-10 lg:py-14">
        @unless ($site->member())
            <div class="mb-8 flex flex-col gap-4 rounded-xl border border-brand-100 bg-brand-50 p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6">
                <p class="text-navy"><strong class="font-semibold">Uzman değerlendirmelerinin tamamı</strong> üyelerimize açıktır. Kurumunuz için abonelik oluşturabilir veya hesabınızla giriş yapabilirsiniz.</p>
                <div class="flex shrink-0 flex-wrap gap-3">
                    <x-button slug="regulation_subscribe" class="btn-primary" />
                    <x-button slug="header_login" class="btn-outline" />
                </div>
            </div>
        @endunless

        <form method="get" class="card grid gap-3 p-4 sm:grid-cols-[1fr_220px_auto] sm:p-5" role="search">
            <label class="sr-only" for="q">Mevzuat ara</label>
            <input id="q" type="search" name="q" value="{{ $term }}" placeholder="Başlık, özet veya sayı ile arayın…" class="field-input">
            <label class="sr-only" for="kategori">Kategori</label>
            <select id="kategori" name="kategori" class="field-input">
                <option value="">Tüm kategoriler</option>
                @foreach ($categories as $item)
                    <option value="{{ $item }}" @selected($item === $category)>{{ $item }}</option>
                @endforeach
            </select>
            <button class="btn-primary">Ara</button>
        </form>

        <p class="mt-6 text-sm text-ink/70">{{ $regulations->total() }} kayıt bulundu</p>

        <div class="mt-3 divide-y divide-slate-200 overflow-hidden rounded-xl border border-slate-200 bg-white">
            @forelse ($regulations as $item)
                <a href="{{ route('regulations.show', $item->slug) }}" class="group grid gap-2 p-5 transition hover:bg-brand-50/50 sm:grid-cols-[140px_1fr_auto] sm:items-center sm:gap-6 sm:p-6">
                    <div class="text-sm">
                        <span class="block font-semibold text-deep">{{ $item->published_at->translatedFormat('j F Y') }}</span>
                        <span class="text-ink/60">{{ $item->reference_no }}</span>
                    </div>
                    <div>
                        <span class="mb-1 inline-block rounded-full bg-brand-50 px-2.5 py-0.5 text-xs font-medium text-brand-700">{{ $item->category }}</span>
                        <h2 class="text-[17px] font-semibold text-navy group-hover:text-brand-600">{{ $item->title }}</h2>
                        <p class="mt-1 text-[15px] text-ink">{{ $item->summary }}</p>
                    </div>
                    <x-icon name="chevron-right" class="hidden size-5 text-brand-500 transition group-hover:translate-x-1 sm:block" />
                </a>
            @empty
                <p class="p-8 text-center text-ink/70">Aramanıza uygun kayıt bulunamadı.</p>
            @endforelse
        </div>
        {{ $regulations->links() }}
    </section>
@endsection
