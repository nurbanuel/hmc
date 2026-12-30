<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Yönetim Paneli Girişi | HMC</title>
    @fonts
    @vite(['resources/css/app.css'])
</head>
<body class="grid min-h-screen place-items-center bg-deep p-5 font-sans text-ink">
    <form method="post" action="{{ route('admin.login') }}" class="card w-full max-w-sm p-8 shadow-2xl" novalidate>
        @csrf
        <img src="{{ media_url($site->section('header')->image, media_url('defaults/logo.png')) }}" alt="HMC Danışmanlık" class="mx-auto h-12 w-auto">
        <h1 class="mt-6 text-center text-xl font-bold text-navy">Yönetim Paneli</h1>
        <p class="mt-1 mb-6 text-center text-sm text-ink/60">Devam etmek için giriş yapın</p>
        <x-alert />
        <div class="grid gap-5">
            <x-form.field name="email" label="E-posta" type="email" required autocomplete="username" autofocus />
            <x-form.field name="password" label="Şifre" type="password" required autocomplete="current-password" />
            <label class="flex items-center gap-2 text-sm text-ink"><input type="checkbox" name="remember" value="1" class="size-4 accent-brand-500"> Beni hatırla</label>
        </div>
        <button class="btn-primary mt-7 w-full py-3">Giriş Yap</button>
        <a href="{{ route('home') }}" class="mt-5 block text-center text-sm text-ink/60 hover:text-brand-600">← Siteye dön</a>
    </form>
</body>
</html>
