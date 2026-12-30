@extends('layouts.site')
@section('title', $regulation->title)

@section('content')
    <x-page-hero :title="$regulation->title" :body="$regulation->summary"
                 :crumbs="[($site->section('page_regulation')->title ?: 'Mevzuat') => route('regulations.index'), $regulation->category => null]" />

    <section class="container-x grid gap-10 py-12 lg:grid-cols-[1fr_300px] lg:py-16">
        <article>
            @if ($canRead)
                <div class="prose-hmc">{!! $site->markdown($regulation->content) !!}</div>
            @else
                <div class="relative overflow-hidden rounded-xl border border-slate-200">
                    <div class="prose-hmc max-h-48 overflow-hidden p-6 blur-[3px] select-none" aria-hidden="true">{{ Str::limit(strip_tags($regulation->content), 400) }}</div>
                    <div class="absolute inset-0 grid place-items-center bg-white/70 p-6 text-center">
                        <div>
                            <p class="text-lg font-semibold text-navy">Uzman değerlendirmesi üyelerimize özeldir.</p>
                            <div class="mt-4 flex flex-wrap justify-center gap-3">
                                <x-button slug="header_login" class="btn-primary" />
                                <x-button slug="regulation_subscribe" class="btn-outline" />
                            </div>
                        </div>
                    </div>
                </div>
            @endif
            <a href="{{ route('regulations.index') }}" class="btn-outline mt-10">← Mevzuat listesi</a>
        </article>

        <aside class="card h-fit p-6">
            <dl class="space-y-4 text-[15px]">
                <div><dt class="text-sm text-ink/60">Kategori</dt><dd class="font-semibold text-navy">{{ $regulation->category }}</dd></div>
                <div><dt class="text-sm text-ink/60">Yayım Tarihi</dt><dd class="font-semibold text-navy">{{ $regulation->published_at->translatedFormat('j F Y') }}</dd></div>
                @if ($regulation->reference_no)<div><dt class="text-sm text-ink/60">Sayı / Referans</dt><dd class="font-semibold text-navy">{{ $regulation->reference_no }}</dd></div>@endif
            </dl>
        </aside>
    </section>
@endsection
