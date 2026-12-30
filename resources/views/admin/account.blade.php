@extends('layouts.admin')
@section('title', 'Hesabım')

@section('content')
    <h1 class="text-2xl font-bold text-navy">Hesabım</h1>
    <p class="mt-1 mb-6 text-ink/70">Giriş bilgilerinizi güncelleyin. Değişiklik için mevcut şifreniz gereklidir.</p>
    <form method="post" action="{{ route('admin.account.update') }}" class="card max-w-2xl p-6 lg:p-8" novalidate>
        @csrf @method('put')
        <div class="grid gap-5 md:grid-cols-2">
            <x-form.field name="name" label="Ad Soyad" :value="$admin->name" required />
            <x-form.field name="email" label="E-posta" type="email" :value="$admin->email" required autocomplete="username" />
            <x-form.field name="password" label="Yeni şifre (değiştirmeyecekseniz boş bırakın)" type="password" autocomplete="new-password" />
            <x-form.field name="password_confirmation" label="Yeni şifre tekrar" type="password" autocomplete="new-password" />
            <div class="md:col-span-2"><x-form.field name="current_password" label="Mevcut şifre" type="password" required autocomplete="current-password" /></div>
        </div>
        <div class="mt-8 border-t border-slate-100 pt-6"><button class="btn-primary">Güncelle</button></div>
    </form>
@endsection
