@extends('layouts.admin')
@section('title', 'Site Ayarları')

@section('content')
    <h1 class="text-2xl font-bold text-navy">Site Ayarları</h1>
    <p class="mt-1 mb-6 text-ink/70">Site başlığı, iletişim bilgileri ve sosyal medya bağlantıları.</p>
    <form method="post" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="card p-6 lg:p-8" novalidate>
        @csrf @method('put')
        <div class="grid gap-6 md:grid-cols-2">
            @foreach ($fields as $field)
                <x-admin.field :field="$field" :value="$values[$field->name] ?? null" />
            @endforeach
        </div>
        <div class="mt-8 border-t border-slate-100 pt-6"><button class="btn-primary">Kaydet</button></div>
    </form>
@endsection
