@extends('layouts.site')
@php($section = $site->section('page_request'))
@section('title', $section->title)

@section('content')
    <x-page-hero :title="$section->title" :subtitle="$section->subtitle" :body="$section->body" :image="$section->image" :crumbs="[$section->title => null]" />

    <section class="container-x grid gap-10 py-12 lg:grid-cols-[1fr_340px] lg:py-16">
        <form method="post" action="{{ route('service-requests.store') }}" class="card p-6 sm:p-8" novalidate>
            @csrf
            <x-alert />

            <h2 class="text-lg font-semibold text-navy">İletişim Bilgileri</h2>
            <div class="mt-4 grid gap-5 sm:grid-cols-2">
                <x-form.field name="full_name" label="Ad Soyad" required autocomplete="name" />
                <x-form.field name="institution" label="Kurum / Kuruluş" required autocomplete="organization" />
                <x-form.field name="job_title" label="Unvan / Görev" autocomplete="organization-title" />
                <x-form.field name="phone" label="Telefon" type="tel" required autocomplete="tel" placeholder="05xx xxx xx xx" />
                <div class="sm:col-span-2"><x-form.field name="email" label="E-posta" type="email" required autocomplete="email" /></div>
            </div>

            <h2 class="mt-8 text-lg font-semibold text-navy">Talep Detayı</h2>
            <div class="mt-4 grid gap-5">
                <x-form.field name="service_id" label="İlgilendiğiniz Hizmet" type="select" :options="$services" :value="$selected" placeholder="Hizmet seçiniz (isteğe bağlı)" />
                <x-form.field name="subject" label="Konu" required />
                <x-form.field name="message" label="Talebinizi kısaca anlatın" type="textarea" rows="6" required placeholder="Kurumunuzun ihtiyacı, hedeflediğiniz takvim ve beklentileriniz…" />
                <x-form.kvkk />
            </div>
            <button class="btn-primary mt-7 w-full sm:w-auto sm:min-w-[200px]">Talebi Gönder</button>
        </form>

        <aside class="space-y-5">
            <div class="rounded-xl bg-deep p-6 text-white">
                <h2 class="text-xl font-semibold">Sonraki adımlar</h2>
                <ol class="mt-4 space-y-4 text-[15px] text-white/85">
                    @foreach (['Talebiniz uzman ekibimize iletilir.', 'İhtiyacınızı netleştirmek için sizinle görüşürüz.', 'Size özel çalışma planı ve teklif hazırlarız.'] as $step)
                        <li class="flex gap-3"><span class="grid size-7 shrink-0 place-items-center rounded-full bg-brand-500 text-sm font-semibold text-white">{{ $loop->iteration }}</span>{{ $step }}</li>
                    @endforeach
                </ol>
            </div>
            <x-contact-card />
        </aside>
    </section>
@endsection
