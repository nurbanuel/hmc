@extends('layouts.site')
@php($section = $site->section('page_contact'))
@section('title', $section->title)

@section('content')
    <x-page-hero :title="$section->title" :subtitle="$section->subtitle" :body="$section->body" :image="$section->image" :crumbs="[$section->title => null]" />

    <section class="container-x grid gap-10 py-12 lg:grid-cols-[340px_1fr] lg:py-16">
        <aside class="space-y-5">
            <x-contact-card />
            <div class="flex flex-wrap gap-2">
                @foreach (['linkedin_url' => 'LinkedIn', 'instagram_url' => 'Instagram', 'x_url' => 'X'] as $key => $label)
                    @if ($site->setting($key))<a href="{{ $site->setting($key) }}" target="_blank" rel="noopener" class="btn-outline">{{ $label }}</a>@endif
                @endforeach
            </div>
        </aside>

        <form method="post" action="{{ route('contact.store') }}" class="card p-6 sm:p-8" novalidate>
            @csrf
            <x-alert />
            <h2 class="text-xl font-semibold text-navy">Bize yazın</h2>
            <div class="mt-5 grid gap-5 sm:grid-cols-2">
                <x-form.field name="full_name" label="Ad Soyad" required autocomplete="name" />
                <x-form.field name="email" label="E-posta" type="email" required autocomplete="email" />
                <x-form.field name="phone" label="Telefon" type="tel" autocomplete="tel" />
                <x-form.field name="subject" label="Konu" required />
                <div class="sm:col-span-2"><x-form.field name="message" label="Mesajınız" type="textarea" rows="6" required /></div>
                <div class="sm:col-span-2"><x-form.kvkk /></div>
            </div>
            <button class="btn-primary mt-7 w-full sm:w-auto sm:min-w-[180px]">Gönder</button>
        </form>
    </section>

    @if (str_starts_with($site->setting('map_url'), 'https://'))
        <section class="container-x pb-14">
            <iframe src="{{ $site->setting('map_url') }}" class="h-80 w-full rounded-2xl border-0 shadow-sm" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Konum haritası"></iframe>
        </section>
    @endif
@endsection
