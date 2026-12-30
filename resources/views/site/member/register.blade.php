@extends('layouts.site')
@php($section = $site->section('page_register'))
@section('title', $section->title)

@section('content')
    <x-page-hero :title="$section->title" :subtitle="$section->subtitle" :body="$section->body" :image="$section->image"
                 :crumbs="[$site->section('page_login')->title => route('member.login'), $section->title => null]" />

    <section class="container-x py-12 lg:py-16">
        <form method="post" action="{{ route('member.register') }}" class="card mx-auto max-w-3xl p-6 sm:p-9" novalidate>
            @csrf
            <x-alert />

            <h2 class="text-lg font-semibold text-navy">Kişisel Bilgiler</h2>
            <div class="mt-4 grid gap-5 sm:grid-cols-2">
                <x-form.field name="full_name" label="Ad Soyad" required autocomplete="name" />
                <x-form.field name="phone" label="Telefon" type="tel" required autocomplete="tel" />
            </div>

            <h2 class="mt-8 text-lg font-semibold text-navy">Kurum Bilgileri</h2>
            <div class="mt-4 grid gap-5 sm:grid-cols-2">
                <x-form.field name="institution" label="Kurum Adı" required autocomplete="organization" />
                <x-form.field name="institution_type" label="Kurum Türü" type="select" :options="App\Enums\InstitutionType::options()" required />
                <div class="sm:col-span-2"><x-form.field name="job_title" label="Unvan / Görev" required autocomplete="organization-title" /></div>
            </div>

            <h2 class="mt-8 text-lg font-semibold text-navy">Hesap Bilgileri</h2>
            <div class="mt-4 grid gap-5 sm:grid-cols-2">
                <div class="sm:col-span-2"><x-form.field name="email" label="E-posta" type="email" required autocomplete="email" /></div>
                <x-form.field name="password" label="Şifre (en az 8 karakter)" type="password" required autocomplete="new-password" />
                <x-form.field name="password_confirmation" label="Şifre Tekrar" type="password" required autocomplete="new-password" />
            </div>

            <div class="mt-6"><x-form.kvkk /></div>
            <div class="mt-7 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <button class="btn-primary sm:min-w-[200px]">Başvuruyu Gönder</button>
                <a href="{{ route('member.login') }}" class="text-[15px] text-ink/80">Zaten üye misiniz? <span class="font-semibold text-brand-700 underline underline-offset-2">Giriş yapın</span></a>
            </div>
        </form>
    </section>
@endsection
