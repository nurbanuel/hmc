@extends('layouts.site')
@php($section = $site->section('page_subscription'))
@section('title', $section->title)

@section('content')
    <x-page-hero :title="$section->title" :subtitle="$section->subtitle" :body="$section->body" :image="$section->image"
                 :crumbs="[$site->section('page_regulation')->title => route('regulations.index'), $section->title => null]" />

    <section class="container-x grid gap-10 py-12 lg:grid-cols-[1fr_340px] lg:py-16">
        <form method="post" action="{{ route('subscription-requests.store') }}" class="card p-6 sm:p-8" novalidate>
            @csrf
            <x-alert />

            <h2 class="text-lg font-semibold text-navy">Kurum Bilgileri</h2>
            <div class="mt-4 grid gap-5 sm:grid-cols-2">
                <div class="sm:col-span-2"><x-form.field name="institution" label="Kurum Adı" required autocomplete="organization" /></div>
                <x-form.field name="institution_type" label="Kurum Türü" type="select" :options="App\Enums\InstitutionType::options()" required />
                <x-form.field name="user_count" label="Kullanıcı Sayısı" type="number" min="1" value="1" required />
            </div>

            <h2 class="mt-8 text-lg font-semibold text-navy">Yetkili Kişi</h2>
            <div class="mt-4 grid gap-5 sm:grid-cols-2">
                <x-form.field name="contact_name" label="Ad Soyad" required autocomplete="name" />
                <x-form.field name="job_title" label="Unvan / Görev" required autocomplete="organization-title" />
                <x-form.field name="email" label="Kurumsal E-posta" type="email" required autocomplete="email" />
                <x-form.field name="phone" label="Telefon" type="tel" required autocomplete="tel" />
            </div>

            <fieldset class="mt-8">
                <legend class="text-lg font-semibold text-navy">Abonelik Dönemi <span class="text-brand-600">*</span></legend>
                <div class="mt-4 grid gap-3 sm:grid-cols-2">
                    @foreach (App\Enums\SubscriptionPlan::cases() as $plan)
                        <label class="flex cursor-pointer items-center gap-3 rounded-lg border border-slate-300 p-4 transition has-checked:border-brand-500 has-checked:bg-brand-50 has-checked:ring-4 has-checked:ring-brand-500/10">
                            <input type="radio" name="plan" value="{{ $plan->value }}" class="size-4 accent-brand-500" @checked(old('plan', 'yearly') === $plan->value)>
                            <span>
                                <span class="block font-semibold text-navy">{{ $plan->label() }}</span>
                                <span class="text-sm text-ink/70">{{ $plan === App\Enums\SubscriptionPlan::Yearly ? 'Kurumlar için önerilen, avantajlı dönem' : 'Esnek, aylık yenilenen dönem' }}</span>
                            </span>
                        </label>
                    @endforeach
                </div>
                @error('plan')<p class="field-error">{{ $message }}</p>@enderror
            </fieldset>

            <div class="mt-6 grid gap-5">
                <x-form.field name="message" label="Eklemek istedikleriniz" type="textarea" rows="4" placeholder="Takip etmek istediğiniz mevzuat alanları, özel talepleriniz…" />
                <x-form.kvkk />
            </div>
            <button class="btn-primary mt-7 w-full sm:w-auto sm:min-w-[200px]">Abonelik Talebi Gönder</button>
        </form>

        <aside class="space-y-5">
            <div class="rounded-xl bg-deep p-6 text-white">
                @if ($icon = $site->section('regulation')->icon)<img src="{{ media_url($icon) }}" alt="" class="h-12 w-auto rounded bg-brand-50 p-1">@endif
                <h2 class="mt-4 text-xl font-semibold">Abonelikle neler kazanırsınız?</h2>
                <ul class="mt-4 space-y-3 text-[15px] text-white/85">
                    @foreach (['Güncel mevzuat değişikliklerine anında erişim', 'Uzman değerlendirmeleri ve uygulama notları', 'Kategori bazlı arama ve filtreleme', 'Uygulama sürecinde danışmanlık desteği'] as $benefit)
                        <li class="flex gap-3"><x-icon name="check" class="mt-0.5 size-5 shrink-0 text-brand-400" />{{ $benefit }}</li>
                    @endforeach
                </ul>
            </div>
            <x-contact-card />
        </aside>
    </section>
@endsection
