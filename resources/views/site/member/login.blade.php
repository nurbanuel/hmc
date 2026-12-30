@extends('layouts.site')
@php
    $section = $site->section('page_login');
    $monitoring = $site->section('monitoring');
@endphp
@section('title', $section->title)

@section('content')
    <section class="bg-mist">
        <div class="container-x grid min-h-[calc(100vh-200px)] items-center gap-10 py-12 lg:grid-cols-2 lg:py-16">
            <div class="hidden lg:block">
                <span class="bar w-14"></span>
                <p class="mt-4 text-lg font-medium text-brand-700">{{ $section->subtitle }}</p>
                <h1 class="mt-1 text-[44px] leading-tight font-bold text-deep">{{ $section->title }}</h1>
                <p class="mt-3 max-w-md text-[17px] text-ink">{{ $section->body }}</p>
                <ul class="mt-8 space-y-4">
                    @foreach (['Projelerinizin ilerleme durumunu anlık görün', 'Son gelişmeleri ve notları takip edin', 'Mevzuat Takip Sistemi’nin tamamına erişin'] as $item)
                        <li class="flex items-center gap-3 text-navy"><span class="grid size-8 place-items-center rounded-full bg-brand-500 text-white"><x-icon name="check" class="size-4" /></span>{{ $item }}</li>
                    @endforeach
                </ul>
            </div>

            <div class="mx-auto w-full max-w-md">
                <form method="post" action="{{ route('member.login') }}" class="card p-7 shadow-xl shadow-navy/5 sm:p-9" novalidate>
                    @csrf
                    @if ($monitoring->icon)<div class="mb-5 inline-grid size-14 place-items-center rounded-xl bg-deep"><img src="{{ media_url($monitoring->icon) }}" alt="" class="h-8 w-auto"></div>@endif
                    <h1 class="text-2xl font-bold text-navy lg:hidden">{{ $section->title }}</h1>
                    <h2 class="hidden text-2xl font-bold text-navy lg:block">Hesabınıza giriş yapın</h2>
                    <p class="mt-1 mb-6 text-[15px] text-ink/70 lg:hidden">{{ $section->body }}</p>
                    <x-alert class="lg:mt-6" />
                    <div class="grid gap-5">
                        <x-form.field name="email" label="E-posta" type="email" required autocomplete="username" />
                        <x-form.field name="password" label="Şifre" type="password" required autocomplete="current-password" />
                        <label class="flex items-center gap-2 text-sm text-ink"><input type="checkbox" name="remember" value="1" class="size-4 accent-brand-500"> Beni hatırla</label>
                    </div>
                    <button class="btn-primary mt-7 w-full py-3">Giriş Yap</button>
                    <p class="mt-6 border-t border-slate-100 pt-5 text-center text-[15px] text-ink/80">
                        Hesabınız yok mu? <x-button slug="login_register" class="font-semibold text-brand-700 underline underline-offset-2" />
                    </p>
                </form>
            </div>
        </div>
    </section>
@endsection
