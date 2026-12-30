@extends('layouts.site')
@section('title', 'Profilim')

@section('content')
    <x-page-hero title="Profilim" :subtitle="$member->institution" :crumbs="[$site->section('member_panel')->title => route('member.dashboard'), 'Profilim' => null]" />

    <section class="container-x py-10 lg:py-14">
        @include('site.member.nav')
        <x-alert class="mt-8" />

        <div class="mt-8 grid gap-8 lg:grid-cols-[1fr_380px]">
            <form method="post" action="{{ route('member.profile.update') }}" class="card p-6 sm:p-8" novalidate>
                @csrf @method('put')
                <h2 class="text-lg font-semibold text-navy">Profil Bilgileri</h2>
                <div class="mt-5 grid gap-5 sm:grid-cols-2">
                    <x-form.field name="full_name" label="Ad Soyad" :value="$member->full_name" required />
                    <x-form.field name="phone" label="Telefon" type="tel" :value="$member->phone" required />
                    <x-form.field name="institution" label="Kurum Adı" :value="$member->institution" required />
                    <x-form.field name="institution_type" label="Kurum Türü" type="select" :options="App\Enums\InstitutionType::options()" :value="$member->institution_type" required />
                    <x-form.field name="job_title" label="Unvan / Görev" :value="$member->job_title" required />
                    <div>
                        <span class="field-label">E-posta</span>
                        <p class="rounded-lg bg-mist px-3.5 py-2.5 text-[15px] text-ink/70">{{ $member->email }}</p>
                    </div>
                </div>
                <button class="btn-primary mt-7">Kaydet</button>
            </form>

            <form method="post" action="{{ route('member.password.update') }}" class="card h-fit p-6 sm:p-8" novalidate>
                @csrf @method('put')
                <h2 class="text-lg font-semibold text-navy">Şifre Değiştir</h2>
                <div class="mt-5 grid gap-5">
                    <x-form.field name="current_password" label="Mevcut Şifre" type="password" required autocomplete="current-password" />
                    <x-form.field name="password" label="Yeni Şifre" type="password" required autocomplete="new-password" />
                    <x-form.field name="password_confirmation" label="Yeni Şifre Tekrar" type="password" required autocomplete="new-password" />
                </div>
                <button class="btn-outline mt-7 w-full">Şifreyi Güncelle</button>
            </form>
        </div>
    </section>
@endsection
